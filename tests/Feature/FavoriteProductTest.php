<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class FavoriteProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_must_log_in_before_viewing_favorites(): void
    {
        $this->get(route('account.favorites.index'))
            ->assertRedirectToRoute('login')
            ->assertSessionHas('url.intended', route('account.favorites.index'));
    }

    #[DataProvider('writeMethods')]
    public function test_guests_cannot_change_favorites_through_json_requests(string $method): void
    {
        $product = Product::factory()->create();

        $this->json($method, route('account.favorites.store', $product))
            ->assertUnauthorized();

        $this->assertDatabaseCount('favorite_products', 0);
    }

    public function test_browser_requests_to_save_favorites_redirect_guests_to_login(): void
    {
        $product = Product::factory()->create();

        $this->from(route('products.index'))
            ->put(route('account.favorites.store', $product))
            ->assertRedirectToRoute('login')
            ->assertSessionHas('url.intended', route('products.index'));

        $this->assertDatabaseCount('favorite_products', 0);
    }

    public function test_customers_can_save_a_product_only_to_their_own_account(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $product = Product::factory()->create();

        $this->actingAs($user)
            ->putJson(route('account.favorites.store', $product), ['user_id' => $otherUser->id])
            ->assertOk()->assertExactJson(['is_favorite' => true]);

        $this->assertDatabaseHas('favorite_products', ['user_id' => $user->id, 'product_id' => $product->id]);
        $this->assertDatabaseMissing('favorite_products', ['user_id' => $otherUser->id, 'product_id' => $product->id]);
    }

    public function test_saving_a_product_again_does_not_duplicate_or_remove_favorites(): void
    {
        $user = User::factory()->create();
        $products = Product::factory()->count(2)->create();
        $user->favoriteProducts()->attach($products->modelKeys());

        $this->actingAs($user)->putJson(route('account.favorites.store', $products->first()))
            ->assertOk()->assertExactJson(['is_favorite' => true]);

        $this->assertDatabaseCount('favorite_products', 2);
        $this->assertDatabaseHas('favorite_products', ['user_id' => $user->id, 'product_id' => $products->last()->id]);
    }

    public function test_removing_a_favorite_keeps_other_customers_favorites(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $product = Product::factory()->create();
        $user->favoriteProducts()->attach($product);
        $otherUser->favoriteProducts()->attach($product);

        $this->actingAs($user)->deleteJson(route('account.favorites.destroy', $product), ['user_id' => $otherUser->id])
            ->assertOk()->assertExactJson(['is_favorite' => false]);

        $this->assertDatabaseMissing('favorite_products', ['user_id' => $user->id, 'product_id' => $product->id]);
        $this->assertDatabaseHas('favorite_products', ['user_id' => $otherUser->id, 'product_id' => $product->id]);
    }

    public function test_removing_an_unsaved_product_does_not_change_other_favorites(): void
    {
        $user = User::factory()->create();
        $savedProduct = Product::factory()->create();
        $unsavedProduct = Product::factory()->create();
        $user->favoriteProducts()->attach($savedProduct);

        $this->actingAs($user)->deleteJson(route('account.favorites.destroy', $unsavedProduct))
            ->assertOk()->assertExactJson(['is_favorite' => false]);

        $this->assertDatabaseCount('favorite_products', 1);
        $this->assertDatabaseHas('favorite_products', ['user_id' => $user->id, 'product_id' => $savedProduct->id]);
    }

    public function test_favorites_page_only_shows_the_customers_active_saved_products(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $savedProduct = Product::factory()->create(['name' => 'Saved development board']);
        $otherProduct = Product::factory()->create(['name' => 'Another customers sensor']);
        $inactiveProduct = Product::factory()->create(['name' => 'Hidden saved board', 'is_active' => false]);
        $user->favoriteProducts()->attach([$savedProduct->id, $inactiveProduct->id]);
        $otherUser->favoriteProducts()->attach($otherProduct);

        $this->actingAs($user)->get(route('account.favorites.index'))
            ->assertOk()
            ->assertSeeText('Sản phẩm yêu thích')
            ->assertSeeText('Saved development board')
            ->assertDontSeeText('Another customers sensor')
            ->assertDontSeeText('Hidden saved board')
            ->assertSee('aria-pressed="true"', false)
            ->assertViewHas('products', fn (LengthAwarePaginator $products): bool => $products->total() === 1);
    }

    public function test_customers_without_favorites_see_the_empty_state(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('account.favorites.index'))
            ->assertOk()
            ->assertSeeText('Bạn chưa có sản phẩm yêu thích')
            ->assertSee(route('products.index'));
    }

    public function test_saved_hearts_remain_selected_when_the_catalog_is_reloaded(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['name' => 'Favorite catalog board']);
        $user->favoriteProducts()->attach($product);

        $this->actingAs($user)->get(route('products.index'))
            ->assertOk()
            ->assertSee('aria-label="Bỏ Favorite catalog board khỏi yêu thích"', false)
            ->assertSee('aria-pressed="true"', false);
    }

    public function test_guest_hearts_link_to_login_protected_favorites_instead_of_local_storage(): void
    {
        Product::factory()->create(['name' => 'Guest catalog board']);

        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee('aria-label="Đăng nhập để yêu thích Guest catalog board"', false)
            ->assertSee('data-header-favorites', false)
            ->assertDontSee('data-product-favorite-toggle=', false);
    }

    public function test_inactive_products_cannot_be_added_to_favorites(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['is_active' => false]);

        $this->actingAs($user)->putJson(route('account.favorites.store', $product))
            ->assertNotFound();

        $this->assertDatabaseCount('favorite_products', 0);
    }

    public function test_customers_can_remove_a_favorite_after_a_product_becomes_inactive(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['is_active' => false]);
        $user->favoriteProducts()->attach($product);

        $this->actingAs($user)->deleteJson(route('account.favorites.destroy', $product))
            ->assertOk()->assertExactJson(['is_favorite' => false]);

        $this->assertDatabaseCount('favorite_products', 0);
    }

    #[DataProvider('writeMethods')]
    public function test_unknown_products_return_not_found_without_creating_favorites(string $method): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->json($method, route('account.favorites.store', 'missing-product'))
            ->assertNotFound();

        $this->assertDatabaseCount('favorite_products', 0);
    }

    public function test_customers_return_to_favorites_after_signing_in(): void
    {
        $user = User::factory()->create(['password' => 'favorite-test-password']);
        $this->get(route('account.favorites.index'))->assertRedirectToRoute('login');

        $this->post(route('login'), ['login' => $user->email, 'password' => 'favorite-test-password'])
            ->assertRedirectToRoute('account.favorites.index');

        $this->assertAuthenticatedAs($user);
    }

    /** @return array<string, array{string}> */
    public static function writeMethods(): array
    {
        return ['save' => ['PUT'], 'remove' => ['DELETE']];
    }
}
