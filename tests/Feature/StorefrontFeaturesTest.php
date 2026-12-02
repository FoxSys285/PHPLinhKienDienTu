<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\PromotionSeeder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_promotions_page_features_the_newest_program_in_its_own_row(): void
    {
        $newest = Coupon::factory()->create([
            'title' => 'Newest program',
            'created_at' => now(),
            'sort_order' => 99,
        ]);
        $older = Coupon::factory()->create([
            'title' => 'Earlier program',
            'created_at' => now()->subDay(),
            'sort_order' => 0,
        ]);

        $response = $this->get(route('pages.promotions'));

        $response->assertOk()
            ->assertViewHas('latestPromotion', fn (Coupon $promotion): bool => $promotion->is($newest))
            ->assertViewHas('remainingPromotions', fn (Collection $promotions): bool => $promotions->modelKeys() === [$older->id])
            ->assertSeeInOrder(['Newest program', 'Các chương trình khuyến mãi khác', 'Earlier program']);
    }

    public function test_promotions_created_at_the_same_time_use_the_newer_record_first(): void
    {
        $this->freezeTime();
        $older = Coupon::factory()->create();
        $newer = Coupon::factory()->create();

        $this->get(route('pages.promotions'))->assertOk()
            ->assertViewHas('latestPromotion', fn (Coupon $promotion): bool => $promotion->is($newer))
            ->assertViewHas('remainingPromotions', fn (Collection $promotions): bool => $promotions->modelKeys() === [$older->id]);
    }

    public function test_latest_promotion_is_selected_only_from_published_available_programs(): void
    {
        $available = Coupon::factory()->create(['created_at' => now()->subDay()]);
        Coupon::factory()->create(['is_active' => false]);
        Coupon::factory()->create(['expires_at' => now()->subHour()]);
        Coupon::factory()->create(['starts_at' => now()->addDay()]);
        Coupon::factory()->create(['usage_limit' => 1, 'used_count' => 1]);
        Coupon::factory()->create(['slug' => null]);

        $this->get(route('pages.promotions'))->assertOk()
            ->assertViewHas('latestPromotion', fn (Coupon $promotion): bool => $promotion->is($available))
            ->assertViewHas('remainingPromotions', fn (Collection $promotions): bool => $promotions->isEmpty())
            ->assertDontSee('Các chương trình khuyến mãi khác');
    }

    public function test_promotions_page_without_available_programs_shows_the_empty_state(): void
    {
        $this->get(route('pages.promotions'))->assertOk()
            ->assertViewHas('latestPromotion', null)
            ->assertSee('Các ưu đãi mới đang được chuẩn bị')
            ->assertDontSee('promotion-card--featured', false);
    }

    public function test_promotion_detail_shows_only_products_from_its_category(): void
    {
        $this->seed(PromotionSeeder::class);
        $sensorCategory = Category::factory()->create(['slug' => 'module-cam-bien', 'name' => 'Module cảm biến']);
        $otherCategory = Category::factory()->create(['slug' => 'other-category']);
        Product::factory()->create(['category_id' => $sensorCategory->id, 'name' => 'BH1750 Sensor Test']);
        Product::factory()->create(['category_id' => $otherCategory->id, 'name' => 'Unrelated Board Test']);

        $response = $this->get(route('promotions.show', 'sensor-lab'));

        $response->assertOk()
            ->assertSee('SENSOR8')
            ->assertSee('BH1750 Sensor Test')
            ->assertDontSee('Unrelated Board Test');
    }

    public function test_promotion_detail_displays_real_product_prices_and_fixed_discount_conditions(): void
    {
        $promotion = Coupon::factory()->create([
            'code' => 'SAVE30', 'type' => 'fixed', 'discount_value' => 30000,
            'minimum_purchase' => 350000, 'category_slugs' => [],
        ]);
        Product::factory()->create([
            'name' => 'Actual Price Board', 'price' => 190000, 'compare_at_price' => 220000, 'stock' => 10,
        ]);

        $this->get(route('promotions.show', $promotion->slug))
            ->assertOk()
            ->assertSee('Actual Price Board')
            ->assertSee('190.000₫')
            ->assertSee('220.000₫')
            ->assertDontSee('160.000₫')
            ->assertSee('350.000₫')
            ->assertSee('30.000₫')
            ->assertSee('Đến khi có thông báo mới')
            ->assertSee('Sao chép mã');
    }

    public function test_contact_form_saves_a_message_for_store_follow_up(): void
    {
        $response = $this->post(route('contact.store'), [
            'name' => 'Nguyễn An',
            'email' => 'an@example.test',
            'phone' => '0900000000',
            'subject' => 'Tư vấn sản phẩm',
            'message' => 'Tôi cần tư vấn một số linh kiện cho dự án.',
        ]);

        $response->assertRedirect(route('pages.contact'));
        $this->assertDatabaseHas('contact_messages', [
            'email' => 'an@example.test',
            'subject' => 'Tư vấn sản phẩm',
            'status' => 'new',
        ]);
    }

    public function test_admin_can_open_the_contact_message_inbox(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        ContactMessage::query()->create([
            'name' => 'Nguyễn An',
            'email' => 'an@example.test',
            'subject' => 'Báo giá linh kiện',
            'message' => 'Tôi cần báo giá cho đơn hàng dự án.',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.contact-messages.index'));

        $response->assertOk()->assertSee('Báo giá linh kiện')->assertSee('an@example.test');
    }
}
