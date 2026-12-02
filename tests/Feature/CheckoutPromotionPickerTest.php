<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class CheckoutPromotionPickerTest extends TestCase
{
    use RefreshDatabase;

    public function test_picker_lists_published_active_programs_including_manual_offers(): void
    {
        $this->freezeTime();
        Coupon::factory()->create(['code' => 'PUBLIC10']);
        Coupon::factory()->create(['code' => 'MANUAL15', 'is_automatic' => false]);

        $this->getJson(route('checkout.promotions.index'))->assertOk()
            ->assertJsonPath('html', fn (string $html): bool => str_contains($html, 'PUBLIC10')
                && str_contains($html, 'MANUAL15') && str_contains($html, 'Áp dụng ưu đãi'));

        $this->assertDatabaseCount('carts', 0);
    }

    #[DataProvider('unavailablePrograms')]
    public function test_picker_does_not_expose_unavailable_or_unpublished_programs(array $attributes): void
    {
        $this->freezeTime();
        Coupon::factory()->create(['code' => 'HIDDENPROGRAM', ...$attributes]);

        $this->getJson(route('checkout.promotions.index'))->assertOk()
            ->assertJsonPath('html', fn (string $html): bool => ! str_contains($html, 'HIDDENPROGRAM'));
    }

    public function test_programs_are_available_at_their_start_and_expiry_boundaries(): void
    {
        $this->freezeTime();
        Coupon::factory()->create(['code' => 'BOUNDARY', 'starts_at' => now(), 'expires_at' => now()]);

        $this->getJson(route('checkout.promotions.index'))->assertOk()
            ->assertJsonPath('html', fn (string $html): bool => str_contains($html, 'BOUNDARY'));
    }

    public function test_picker_has_an_empty_state_when_no_program_is_available(): void
    {
        $this->getJson(route('checkout.promotions.index'))->assertOk()
            ->assertJsonPath('html', fn (string $html): bool => str_contains($html, 'Chưa có ưu đãi còn hiệu lực'));
    }

    public function test_program_titles_and_descriptions_are_escaped_in_the_picker(): void
    {
        Coupon::factory()->create(['title' => '<script>alert(1)</script>', 'description' => '<img src=x onerror=alert(2)>']);

        $response = $this->getJson(route('checkout.promotions.index'));

        $response->assertOk();
        $html = $response->json('html');
        $this->assertStringContainsString('&lt;script&gt;', $html);
        $this->assertStringNotContainsString('<script>', $html);
        $this->assertStringNotContainsString('<img src=x', $html);
    }

    public function test_checkout_uses_a_picker_and_keeps_the_applied_code_in_a_hidden_field(): void
    {
        $user = User::factory()->create();
        $this->cart($user);
        Coupon::factory()->create(['code' => 'CHECKOUT10']);

        $this->actingAs($user)->get(route('checkout.create'))->assertOk()
            ->assertSee('type="hidden" name="coupon_code" value="CHECKOUT10"', false)
            ->assertSee('data-open-promotion-picker', false)
            ->assertSee('data-promotion-picker', false)
            ->assertSeeText('Kiểm tra')
            ->assertDontSee('placeholder="Nhập mã nếu có"', false);
    }

    public function test_selected_manual_program_is_preserved_after_other_checkout_fields_fail_validation(): void
    {
        $user = User::factory()->create();
        $this->cart($user);
        Coupon::factory()->create(['code' => 'RESTORE20', 'discount_value' => 20, 'is_automatic' => false]);

        $this->actingAs($user)->withSession(['_old_input' => ['coupon_code' => 'RESTORE20']])
            ->get(route('checkout.create'))->assertOk()
            ->assertSee('type="hidden" name="coupon_code" value="RESTORE20"', false);
    }

    public function test_an_expired_previous_selection_does_not_prevent_checkout_from_reopening(): void
    {
        $this->freezeTime();
        $user = User::factory()->create();
        $this->cart($user);
        Coupon::factory()->create(['code' => 'EXPIRED20', 'expires_at' => now()->subDay(), 'is_automatic' => false]);
        Coupon::factory()->create(['code' => 'CURRENT10']);

        $this->actingAs($user)->withSession(['_old_input' => ['coupon_code' => 'EXPIRED20']])
            ->get(route('checkout.create'))->assertOk()
            ->assertSee('type="hidden" name="coupon_code" value="CURRENT10"', false);
    }

    public function test_selected_manual_program_returns_the_actual_applied_code_and_totals(): void
    {
        $user = User::factory()->create();
        $cart = $this->cart($user);
        $coupon = Coupon::factory()->create(['code' => 'PICKER20', 'title' => 'Selected program', 'discount_value' => 20, 'is_automatic' => false]);

        $this->actingAs($user)->postJson(route('checkout.promotion'), ['coupon_code' => 'PICKER20'])->assertOk()
            ->assertJsonPath('coupon_code', 'PICKER20')->assertJsonPath('coupon_title', 'Selected program')
            ->assertJsonPath('html', fn (string $html): bool => str_contains($html, 'PICKER20') && str_contains($html, '40.000'));

        $this->assertSame(0, $coupon->fresh()->used_count);
        $this->assertSame(1, $cart->items()->count());
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_picker_returns_the_better_automatic_program_when_a_selected_offer_costs_more(): void
    {
        $user = User::factory()->create();
        $this->cart($user);
        Coupon::factory()->create(['code' => 'AUTOMATIC20', 'discount_value' => 20]);
        Coupon::factory()->create(['code' => 'SELECTED10', 'discount_value' => 10, 'is_automatic' => false]);

        $this->actingAs($user)->postJson(route('checkout.promotion'), ['coupon_code' => 'SELECTED10'])->assertOk()
            ->assertJsonPath('coupon_code', 'AUTOMATIC20');
    }

    public function test_a_program_expiring_after_the_picker_loads_cannot_be_applied(): void
    {
        $this->freezeTime();
        $user = User::factory()->create();
        $cart = $this->cart($user);
        $coupon = Coupon::factory()->create(['code' => 'EXPIRESLATER', 'expires_at' => now()->addMinute(), 'is_automatic' => false]);
        $this->getJson(route('checkout.promotions.index'))->assertOk()
            ->assertJsonPath('html', fn (string $html): bool => str_contains($html, 'EXPIRESLATER'));
        $this->travel(2)->minutes();

        $this->actingAs($user)->postJson(route('checkout.promotion'), ['coupon_code' => 'EXPIRESLATER'])
            ->assertUnprocessable()->assertJsonValidationErrors('coupon_code');

        $this->assertSame(0, $coupon->fresh()->used_count);
        $this->assertSame(1, $cart->items()->count());
    }

    public function test_selected_offers_still_require_the_minimum_eligible_cart_value(): void
    {
        $user = User::factory()->create();
        $this->cart($user);
        $coupon = Coupon::factory()->create(['code' => 'MINIMUM300', 'minimum_purchase' => 300000, 'is_automatic' => false]);

        $this->actingAs($user)->postJson(route('checkout.promotion'), ['coupon_code' => 'MINIMUM300'])
            ->assertUnprocessable()->assertJsonValidationErrors('coupon_code');

        $this->assertSame(0, $coupon->fresh()->used_count);
    }

    public function test_automatic_selection_returns_no_code_when_no_program_reduces_the_total(): void
    {
        $user = User::factory()->create();
        $this->cart($user);

        $this->actingAs($user)->postJson(route('checkout.promotion'), ['coupon_code' => ''])->assertOk()
            ->assertJsonPath('coupon_code', null)->assertJsonPath('coupon_title', null);
    }

    /** @return array<string, array{array<string, mixed>}> */
    public static function unavailablePrograms(): array
    {
        return [
            'inactive' => [['is_active' => false]],
            'expired' => [['expires_at' => 'yesterday']],
            'not started' => [['starts_at' => 'tomorrow']],
            'usage exhausted' => [['usage_limit' => 5, 'used_count' => 5]],
            'without public slug' => [['slug' => null]],
            'without public title' => [['title' => null]],
        ];
    }

    private function cart(User $user): Cart
    {
        $product = Product::factory()->create(['price' => 200000, 'stock' => 10]);
        $cart = Cart::factory()->create(['user_id' => $user->id]);
        $cart->items()->create(['product_id' => $product->id, 'quantity' => 1]);

        return $cart;
    }
}
