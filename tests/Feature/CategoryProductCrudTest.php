<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class CategoryProductCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_and_update_categories_with_a_parent(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $parent = Category::factory()->create(['name' => 'Tụ điện']);

        $response = $this->actingAs($admin)->post(route('admin.categories.store'), $this->categoryData([
            'name' => 'Tụ tantalum',
            'slug' => '',
            'parent_id' => $parent->id,
        ]));

        $response->assertRedirectToRoute('admin.categories.index')->assertSessionHasNoErrors();
        $category = Category::query()->where('slug', 'tu-tantalum')->firstOrFail();
        $this->assertSame($parent->id, $category->parent_id);

        $updateData = $this->categoryData([
            'name' => 'Tụ tantalum cao cấp',
            'slug' => 'tu-tantalum-cao-cap',
            'parent_id' => '',
            'description' => 'Dòng tụ điện dùng cho mạch công suất.',
            'sort_order' => 4,
        ]);
        unset($updateData['is_active']);

        $this->actingAs($admin)
            ->put(route('admin.categories.update', $category), $updateData)
            ->assertRedirectToRoute('admin.categories.index')
            ->assertSessionHasNoErrors();

        $category->refresh();
        $this->assertSame('tu-tantalum-cao-cap', $category->slug);
        $this->assertNull($category->parent_id);
        $this->assertFalse($category->is_active);
        $this->assertSame('Dòng tụ điện dùng cho mạch công suất.', $category->description);
    }

    public function test_category_slug_must_be_valid_and_unique(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Category::factory()->create(['slug' => 'existing-category']);

        $this->actingAs($admin)
            ->post(route('admin.categories.store'), $this->categoryData(['slug' => 'existing-category']))
            ->assertRedirect()
            ->assertSessionHasErrors('slug');

        $this->actingAs($admin)
            ->post(route('admin.categories.store'), $this->categoryData(['slug' => 'Invalid Slug']))
            ->assertRedirect()
            ->assertSessionHasErrors('slug');

        $this->assertDatabaseCount('categories', 1);
    }

    public function test_category_cannot_become_its_own_ancestor(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::factory()->create(['slug' => 'parent-category']);
        $child = Category::factory()->create(['parent_id' => $category->id]);

        $this->actingAs($admin)
            ->put(route('admin.categories.update', $category), $this->categoryData([
                'slug' => $category->slug,
                'parent_id' => $child->id,
            ]))
            ->assertRedirect()
            ->assertSessionHasErrors('parent_id');

        $this->actingAs($admin)
            ->put(route('admin.categories.update', $category), $this->categoryData([
                'slug' => $category->slug,
                'parent_id' => $category->id,
            ]))
            ->assertRedirect()
            ->assertSessionHasErrors('parent_id');

        $this->assertNull($category->fresh()->parent_id);
    }

    public function test_category_search_pagination_keeps_search_and_status_filters(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        for ($index = 1; $index <= 16; $index++) {
            Category::factory()->create([
                'name' => 'Core Sensor '.$index,
                'slug' => 'core-sensor-'.$index,
                'is_active' => true,
            ]);
        }

        Category::factory()->create(['name' => 'Unrelated category', 'slug' => 'unrelated-category']);

        $response = $this->actingAs($admin)->get(route('admin.categories.index', [
            'q' => 'Core Sensor',
            'status' => 'active',
        ]));

        $response->assertOk()->assertSee('Core Sensor 1');
        $categories = $response->viewData('categories');
        $this->assertSame(16, $categories->total());

        parse_str((string) parse_url($categories->url(2), PHP_URL_QUERY), $query);
        $this->assertSame('Core Sensor', $query['q']);
        $this->assertSame('active', $query['status']);
    }

    public function test_categories_with_products_or_children_cannot_be_deleted(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $parent = Category::factory()->create(['slug' => 'parent-category']);
        Category::factory()->create(['parent_id' => $parent->id]);
        $categoryWithProduct = Category::factory()->create(['slug' => 'category-with-product']);
        Product::factory()->create(['category_id' => $categoryWithProduct->id, 'stock' => 0]);

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $parent))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $categoryWithProduct))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertModelExists($parent);
        $this->assertModelExists($categoryWithProduct);
    }

    public function test_admin_can_delete_an_empty_category(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::factory()->create();

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirectToRoute('admin.categories.index')
            ->assertSessionHas('success', 'Danh mục đã được xóa.');

        $this->assertModelMissing($category);
    }

    public function test_category_management_requires_an_admin_account(): void
    {
        $this->get(route('admin.categories.index'))->assertRedirectToRoute('login');

        $customer = User::factory()->create(['role' => 'customer']);
        $this->actingAs($customer)->get(route('admin.categories.index'))->assertForbidden();

        $salesUser = User::factory()->create(['role' => 'sales']);
        $this->actingAs($salesUser)->get(route('admin.categories.index'))->assertForbidden();

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get(route('admin.categories.index'))->assertOk();
    }

    public function test_admin_can_create_and_update_products_with_price_tiers_and_stock_history(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::factory()->create();
        $otherCategory = Category::factory()->create();

        $response = $this->actingAs($admin)->post(route('admin.products.store'), $this->productData($category, [
            'name' => 'New Sensor Board',
            'sku' => 'NEW-SENSOR-BOARD',
            'stock' => 20,
            'tiers' => [
                ['minimum_quantity' => 10, 'unit_price' => 11000],
            ],
        ]));

        $response->assertRedirectToRoute('admin.products.index')->assertSessionHasNoErrors();
        $product = Product::query()->where('sku', 'NEW-SENSOR-BOARD')->firstOrFail();
        $this->assertSame($category->id, $product->category_id);
        $this->assertStringStartsWith('new-sensor-board-', $product->slug);
        $this->assertDatabaseHas('price_tiers', [
            'product_id' => $product->id,
            'minimum_quantity' => 10,
            'maximum_quantity' => null,
            'unit_price' => 11000,
        ]);
        $this->assertDatabaseHas('inventory_movements', [
            'product_id' => $product->id,
            'type' => 'opening',
            'quantity' => 20,
        ]);

        $response = $this->actingAs($admin)->put(route('admin.products.update', $product), $this->productData($otherCategory, [
            'name' => 'Updated Sensor Board',
            'sku' => 'UPDATED-SENSOR-BOARD',
            'price' => 14500,
            'stock' => 24,
            'tiers' => [
                ['minimum_quantity' => 25, 'unit_price' => 13000],
            ],
        ]));

        $response->assertRedirectToRoute('admin.products.index')->assertSessionHasNoErrors();
        $product->refresh();
        $this->assertSame('UPDATED-SENSOR-BOARD', $product->sku);
        $this->assertSame($otherCategory->id, $product->category_id);
        $this->assertSame('14500.00', $product->price);
        $this->assertSame(24, $product->stock);
        $this->assertStringStartsWith('updated-sensor-board-', $product->slug);
        $this->assertDatabaseHas('price_tiers', [
            'product_id' => $product->id,
            'minimum_quantity' => 25,
            'maximum_quantity' => null,
            'unit_price' => 13000,
        ]);
        $this->assertDatabaseHas('inventory_movements', [
            'product_id' => $product->id,
            'type' => 'adjustment',
            'quantity' => 4,
        ]);
    }

    public function test_product_creation_rejects_duplicate_sku_and_disabled_categories(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::factory()->create();
        $disabledCategory = Category::factory()->create(['is_active' => false]);
        Product::factory()->create(['sku' => 'DUPLICATE-SKU', 'stock' => 0]);

        $this->actingAs($admin)
            ->post(route('admin.products.store'), $this->productData($category, ['sku' => 'DUPLICATE-SKU']))
            ->assertRedirect()
            ->assertSessionHasErrors('sku');

        $this->actingAs($admin)
            ->post(route('admin.products.store'), $this->productData($disabledCategory, ['sku' => 'DISABLED-CATEGORY-SKU']))
            ->assertRedirect()
            ->assertSessionHasErrors('category_id');

        $this->assertDatabaseCount('products', 1);
    }

    public function test_product_edit_keeps_its_existing_disabled_category_available(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::factory()->create(['is_active' => false]);
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'name' => 'Existing Disabled Category Product',
            'sku' => 'EXISTING-DISABLED-CATEGORY',
            'stock' => 0,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.products.edit', $product))
            ->assertOk()
            ->assertSee('ngừng hoạt động');

        $this->actingAs($admin)
            ->put(route('admin.products.update', $product), $this->productData($category, [
                'name' => $product->name,
                'sku' => $product->sku,
                'stock' => 0,
            ]))
            ->assertRedirectToRoute('admin.products.index')
            ->assertSessionHasNoErrors();

        $this->assertSame($category->id, $product->fresh()->category_id);
    }

    public function test_product_search_pagination_keeps_the_search_term(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::factory()->create();
        Product::factory()->count(21)->create([
            'category_id' => $category->id,
            'name' => 'Searchable Sensor',
            'stock' => 0,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.products.index', ['q' => 'Searchable Sensor']));

        $response->assertOk()->assertSee('Searchable Sensor');
        $products = $response->viewData('products');
        $this->assertSame(21, $products->total());

        parse_str((string) parse_url($products->url(2), PHP_URL_QUERY), $query);
        $this->assertSame('Searchable Sensor', $query['q']);
    }

    public function test_product_with_order_history_cannot_be_deleted(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $product = Product::factory()->create(['stock' => 0, 'reserved_stock' => 0]);
        $order = Order::query()->create([
            'order_number' => 'TEST-ORDER-2026-0001',
            'status' => 'completed',
            'payment_method' => 'cod',
            'payment_status' => 'paid',
            'customer_name' => 'Test Customer',
            'customer_email' => 'customer@example.test',
            'customer_phone' => '0900000000',
            'shipping_address' => '1 Test Road',
            'subtotal' => 25000,
            'total' => 25000,
        ]);
        $orderItem = $order->items()->create([
            'product_id' => $product->id,
            'sku' => $product->sku,
            'product_name' => $product->name,
            'quantity' => 1,
            'unit_price' => 25000,
            'line_total' => 25000,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.products.destroy', $product))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertModelExists($product);
        $this->assertModelExists($order);
        $this->assertModelExists($orderItem);
        $this->assertSame($product->id, $orderItem->fresh()->product_id);
    }

    public function test_product_with_reserved_stock_cannot_be_deleted(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $product = Product::factory()->create(['stock' => 2, 'reserved_stock' => 1]);

        $this->actingAs($admin)
            ->delete(route('admin.products.destroy', $product))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertModelExists($product);
    }

    public function test_admin_can_delete_a_product_without_inventory_or_business_history(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $product = Product::factory()->create(['stock' => 0, 'reserved_stock' => 0]);
        $priceTier = $product->priceTiers()->create([
            'price_group' => 'retail',
            'minimum_quantity' => 10,
            'maximum_quantity' => null,
            'unit_price' => 9000,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.products.destroy', $product))
            ->assertRedirectToRoute('admin.products.index')
            ->assertSessionHas('success', 'Sản phẩm đã được xóa.');

        $this->assertModelMissing($product);
        $this->assertModelMissing($priceTier);
    }

    public function test_product_writes_roll_back_when_audit_logging_fails(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'sku' => 'ROLLBACK-SKU',
            'price' => 10000,
            'stock' => 0,
        ]);
        $priceTier = $product->priceTiers()->create([
            'price_group' => 'retail',
            'minimum_quantity' => 10,
            'maximum_quantity' => null,
            'unit_price' => 9000,
        ]);

        $this->mock(AuditLogService::class)
            ->shouldReceive('record')
            ->once()
            ->andThrow(new RuntimeException('Audit log write failed.'));

        $response = $this->actingAs($admin)->put(route('admin.products.update', $product), $this->productData($category, [
            'sku' => 'ROLLBACK-SKU-UPDATED',
            'price' => 12500,
            'stock' => 4,
            'tiers' => [
                ['minimum_quantity' => 20, 'unit_price' => 10500],
            ],
        ]));

        $response->assertServerError();
        $this->assertSame('ROLLBACK-SKU', $product->fresh()->sku);
        $this->assertSame('10000.00', $product->fresh()->price);
        $this->assertSame(0, $product->fresh()->stock);
        $this->assertDatabaseCount('inventory_movements', 0);
        $this->assertModelExists($priceTier);
    }

    public function test_admin_shortcut_redirects_to_the_existing_protected_dashboard(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.dashboard'));
        $this->get(route('admin.dashboard'))->assertRedirectToRoute('login');
    }

    /**
     * @param array{
     *     name?: string,
     *     slug?: string,
     *     parent_id?: int|string|null,
     *     description?: string|null,
     *     sort_order?: int|string,
     *     is_active?: bool|string|null
     * } $overrides
     * @return array{
     *     name: string,
     *     slug: string,
     *     parent_id: int|string|null,
     *     description: string|null,
     *     sort_order: int|string,
     *     is_active: bool|string|null
     * }
     */
    private function categoryData(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Mạch điều khiển',
            'slug' => 'mach-dieu-khien',
            'parent_id' => null,
            'description' => 'Danh mục linh kiện điều khiển.',
            'sort_order' => 3,
            'is_active' => '1',
        ], $overrides);
    }

    /**
     * @param array{
     *     sku?: string,
     *     mpn?: string,
     *     name?: string,
     *     brand?: string|null,
     *     description?: string|null,
     *     specifications_text?: string,
     *     image_url?: string|null,
     *     datasheet_url?: string|null,
     *     price?: int|float|string,
     *     compare_at_price?: int|float|string,
     *     stock?: int|string,
     *     minimum_stock?: int|string,
     *     moq?: int|string,
     *     pack_size?: int|string,
     *     is_rohs?: bool|int|string,
     *     is_esd_sensitive?: bool|int|string,
     *     allow_backorder?: bool|int|string,
     *     is_active?: bool|int|string,
     *     tiers?: array<int, array{minimum_quantity: int|string, unit_price: int|float|string}>
     * } $overrides
     * @return array{
     *     category_id: int,
     *     sku: string,
     *     mpn: string,
     *     name: string,
     *     brand: string,
     *     description: string,
     *     specifications_text: string,
     *     image_url: string,
     *     datasheet_url: string,
     *     price: int|float|string,
     *     compare_at_price: int|float|string,
     *     stock: int|string,
     *     minimum_stock: int|string,
     *     moq: int|string,
     *     pack_size: int|string,
     *     is_rohs: bool|int|string,
     *     is_esd_sensitive: bool|int|string,
     *     allow_backorder: bool|int|string,
     *     is_active: bool|int|string,
     *     tiers: array<int, array{minimum_quantity: int|string, unit_price: int|float|string}>
     * }
     */
    private function productData(Category $category, array $overrides = []): array
    {
        return array_merge([
            'category_id' => $category->id,
            'sku' => 'SENSOR-BASE-001',
            'mpn' => 'SENSOR-MPN-001',
            'name' => 'Sensor Base Product',
            'brand' => 'Example Electronics',
            'description' => 'A test product description.',
            'specifications_text' => "Điện áp: 5V\nGói: DIP-8",
            'image_url' => '',
            'datasheet_url' => '',
            'price' => 10000,
            'compare_at_price' => '',
            'stock' => 0,
            'minimum_stock' => 5,
            'moq' => 1,
            'pack_size' => 1,
            'is_rohs' => '1',
            'is_esd_sensitive' => '0',
            'allow_backorder' => '0',
            'is_active' => '1',
            'tiers' => [],
        ], $overrides);
    }
}
