<?php

namespace Tests\Feature;

use App\Models\Coupon;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class StorefrontPresentationTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_hero_displays_current_promotions_with_their_actual_conditions(): void
    {
        $promotion = Coupon::factory()->create([
            'title' => 'Board development offer',
            'code' => 'BOARD15',
            'discount_value' => 15,
            'minimum_purchase' => 250000,
            'sort_order' => 2,
        ]);
        $firstPromotion = Coupon::factory()->create(['sort_order' => 1]);

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('Board development offer')
            ->assertDontSee('BOARD15')
            ->assertDontSee('data-copy-promotion-code', false)
            ->assertSee('Giảm 15%')
            ->assertSee('250.000₫')
            ->assertSee(route('promotions.show', $promotion->slug))
            ->assertSee(route('pages.promotions'))
            ->assertViewHas('heroPromotions', fn (Collection $promotions): bool => $promotions->modelKeys() === [$firstPromotion->id, $promotion->id]);
    }

    public function test_home_hero_excludes_unavailable_and_unpublished_promotions(): void
    {
        $available = Coupon::factory()->create();
        Coupon::factory()->create(['is_active' => false]);
        Coupon::factory()->create(['expires_at' => now()->subDay()]);
        Coupon::factory()->create(['starts_at' => now()->addDay()]);
        Coupon::factory()->create(['usage_limit' => 5, 'used_count' => 5]);
        Coupon::factory()->create(['slug' => null]);
        Coupon::factory()->create(['title' => null]);

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertViewHas('heroPromotions', fn (Collection $promotions): bool => $promotions->modelKeys() === [$available->id])
            ->assertDontSee('data-promotion-next', false);
    }

    public function test_home_without_available_promotions_keeps_the_catalog_accessible(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSeeText('Săn ưu đãi linh kiện')
            ->assertSee(route('products.index'))
            ->assertViewHas('heroPromotions', fn (Collection $promotions): bool => $promotions->isEmpty())
            ->assertDontSee('data-promotion-carousel', false);
    }

    public function test_product_strip_displays_the_price_for_the_minimum_purchase_quantity(): void
    {
        $product = Product::factory()->create([
            'sku' => 'BOARD-ARDUINO-UNO-R3',
            'name' => 'Arduino for the product strip',
            'image_url' => 'https://example.test/arduino.webp',
            'price' => 185000,
            'moq' => 5,
        ]);
        $product->priceTiers()->create([
            'price_group' => 'retail',
            'minimum_quantity' => 5,
            'unit_price' => 175000,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('Arduino for the product strip')
            ->assertSee('175.000₫')
            ->assertSeeInOrder(['data-moving-products', 'Arduino for the product strip', '175.000₫', 'class="home-service-row"'], false)
            ->assertSee(route('products.show', $product))
            ->assertSee('data-moving-products', false)
            ->assertDontSee('data-product-carousel', false)
            ->assertViewHas('showcaseProducts', fn (Collection $products): bool => $products->modelKeys() === [$product->id]);
    }

    public function test_product_strip_only_uses_active_products_with_images_and_is_bounded(): void
    {
        $featured = Product::factory()->create([
            'sku' => 'BOARD-ESP32-DEVKIT',
            'image_url' => 'https://example.test/esp32.webp',
            'created_at' => now()->subDay(),
        ]);
        Product::factory()->count(13)->create(['image_url' => 'https://example.test/board.webp']);
        Product::factory()->create(['image_url' => null]);
        Product::factory()->create(['image_url' => '']);
        Product::factory()->create(['is_active' => false, 'image_url' => 'https://example.test/inactive.webp']);

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertViewHas('showcaseProducts', fn (Collection $products): bool => $products->count() === 10
                && $products->first()->is($featured)
                && $products->every(fn (Product $product): bool => $product->is_active && filled($product->image_url)));
    }

    public function test_home_without_product_photos_omits_the_moving_strip(): void
    {
        Product::factory()->create(['image_url' => null]);

        $this->get(route('home'))->assertOk()->assertDontSee('data-moving-products', false);
    }

    #[DataProvider('customerPages')]
    public function test_customer_pages_render_with_their_page_title(string $routeName, string $heading): void
    {
        $response = $this->get(route($routeName));

        $response->assertOk()->assertSeeText($heading);
    }

    /** @return array<string, array{string, string}> */
    public static function customerPages(): array
    {
        return [
            'catalog' => ['products.index', 'Linh kiện điện tử'],
            'cart' => ['cart.index', 'Giỏ hàng'],
            'login' => ['login', 'Đăng nhập'],
            'registration' => ['register', 'Tạo tài khoản'],
            'password recovery' => ['password.request', 'Quên mật khẩu?'],
            'promotions' => ['pages.promotions', 'Ưu đãi đang'],
            'support' => ['pages.support', 'Chúng tôi có thể giúp gì?'],
            'contact' => ['pages.contact', 'Gửi yêu cầu liên hệ'],
            'shipping' => ['pages.shipping', 'Giao hàng & thanh toán'],
            'returns' => ['pages.returns', 'Đổi trả & bảo hành'],
            'privacy' => ['pages.privacy', 'Chính sách bảo vệ dữ liệu'],
        ];
    }

    public function test_customers_can_open_the_account_pages_and_switch_between_them(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        foreach (['account.index', 'account.orders.index', 'account.profile.edit'] as $routeName) {
            $this->get(route($routeName))
                ->assertOk()
                ->assertSee(route('account.profile.edit'))
                ->assertSee(route('account.orders.index'));
        }
    }
}
