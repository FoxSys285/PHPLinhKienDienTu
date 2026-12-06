<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class CartFeedbackTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_add_a_product_with_json_feedback_and_a_cart_cookie(): void
    {
        $product = Product::factory()->create(['stock' => 10]);

        $this->postJson(route('cart.store', $product), ['quantity' => 2])
            ->assertOk()
            ->assertExactJson([
                'message' => 'Đã thêm sản phẩm vào giỏ hàng.',
                'cart_count' => 2,
                'cart_url' => route('cart.index'),
            ])
            ->assertCookie('cart_token');

        $this->assertDatabaseHas('cart_items', ['product_id' => $product->id, 'quantity' => 2]);
        $this->assertDatabaseCount('carts', 1);
    }

    public function test_repeated_guest_additions_use_the_existing_cart_and_return_the_total_quantity(): void
    {
        $product = Product::factory()->create(['stock' => 10]);
        $otherProduct = Product::factory()->create();
        $cart = Cart::factory()->create();
        $cart->items()->create(['product_id' => $product->id, 'quantity' => 2]);
        $cart->items()->create(['product_id' => $otherProduct->id, 'quantity' => 3]);

        $this->withCredentials()->withCookie('cart_token', $cart->token)
            ->postJson(route('cart.store', $product), ['quantity' => 1])
            ->assertOk()->assertJsonPath('cart_count', 6);

        $this->assertDatabaseHas('cart_items', ['cart_id' => $cart->id, 'product_id' => $product->id, 'quantity' => 3]);
        $this->assertDatabaseCount('carts', 1);
        $this->assertDatabaseCount('cart_items', 2);
    }

    public function test_authenticated_addition_updates_only_the_current_users_cart(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $product = Product::factory()->create(['stock' => 10]);
        $otherCart = Cart::factory()->create(['user_id' => $otherUser->id]);
        $otherCart->items()->create(['product_id' => $product->id, 'quantity' => 4]);

        $this->actingAs($user)->postJson(route('cart.store', $product), ['quantity' => 2])
            ->assertOk()->assertJsonPath('cart_count', 2);

        $cart = Cart::query()->where('user_id', $user->id)->firstOrFail();
        $this->assertDatabaseHas('cart_items', ['cart_id' => $cart->id, 'product_id' => $product->id, 'quantity' => 2]);
        $this->assertDatabaseHas('cart_items', ['cart_id' => $otherCart->id, 'product_id' => $product->id, 'quantity' => 4]);
    }

    #[DataProvider('invalidPurchaseQuantities')]
    public function test_invalid_purchase_quantities_return_422_without_adding_an_item(int $quantity, int $minimum, int $packSize, int $stock, string $message): void
    {
        $product = Product::factory()->create(['stock' => $stock, 'moq' => $minimum, 'pack_size' => $packSize]);

        $this->postJson(route('cart.store', $product), ['quantity' => $quantity])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['quantity' => $message])
            ->assertCookie('cart_token');

        $this->assertDatabaseCount('cart_items', 0);
    }

    /** @return array<string, array{int, int, int, int, string}> */
    public static function invalidPurchaseQuantities(): array
    {
        return [
            'below minimum' => [1, 5, 1, 10, 'Số lượng phải từ 5 và theo bội số 1.'],
            'incorrect pack size' => [3, 2, 2, 10, 'Số lượng phải từ 2 và theo bội số 2.'],
            'insufficient stock' => [6, 1, 1, 5, 'Số lượng vượt quá tồn kho khả dụng.'],
        ];
    }

    public function test_stock_validation_includes_quantity_already_in_the_cart(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['stock' => 5]);
        $cart = Cart::factory()->create(['user_id' => $user->id]);
        $cart->items()->create(['product_id' => $product->id, 'quantity' => 4]);

        $this->actingAs($user)->postJson(route('cart.store', $product), ['quantity' => 2])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['quantity' => 'Số lượng vượt quá tồn kho khả dụng.']);

        $this->assertDatabaseHas('cart_items', ['cart_id' => $cart->id, 'product_id' => $product->id, 'quantity' => 4]);
    }

    public function test_backordered_product_can_be_added_with_json_feedback(): void
    {
        $product = Product::factory()->create(['stock' => 0, 'allow_backorder' => true]);

        $this->postJson(route('cart.store', $product), ['quantity' => 2])
            ->assertOk()->assertJsonPath('cart_count', 2);

        $this->assertDatabaseHas('cart_items', ['product_id' => $product->id, 'quantity' => 2]);
    }

    public function test_inactive_product_returns_404_without_modifying_the_cart(): void
    {
        $product = Product::factory()->create(['is_active' => false]);

        $this->postJson(route('cart.store', $product), ['quantity' => 1])->assertNotFound();

        $this->assertDatabaseCount('cart_items', 0);
        $this->assertDatabaseCount('carts', 0);
    }

    public function test_html_addition_still_redirects_to_the_cart_with_a_confirmation(): void
    {
        $product = Product::factory()->create(['stock' => 10]);

        $this->post(route('cart.store', $product), ['quantity' => 1])
            ->assertRedirectToRoute('cart.index')
            ->assertSessionHas('success', 'Đã thêm sản phẩm vào giỏ hàng.');

        $this->assertDatabaseHas('cart_items', ['product_id' => $product->id, 'quantity' => 1]);
    }

    public function test_html_stock_failure_still_returns_to_the_product_with_an_error(): void
    {
        $product = Product::factory()->create(['stock' => 0]);

        $this->from(route('products.show', $product))->post(route('cart.store', $product), ['quantity' => 1])
            ->assertRedirect(route('products.show', $product))
            ->assertSessionHasErrors(['quantity' => 'Số lượng vượt quá tồn kho khả dụng.']);

        $this->assertDatabaseCount('cart_items', 0);
    }
}
