<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Database\Factories\OrderFactory;
use Database\Factories\OrderItemFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ProductReviewTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.cloudinary' => [
            'cloud_name' => 'review-test', 'api_key' => 'test-key', 'api_secret' => 'test-secret',
            'review_images_folder' => 'reviews/images', 'review_videos_folder' => 'reviews/videos',
        ]]);
        Http::preventStrayRequests();
    }

    public function test_a_buyer_can_save_a_half_star_review_without_publishing_or_changing_its_owner(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();
        $this->purchase($user, $product);

        $this->actingAs($user)->post(route('reviews.store', $product), [
            'rating' => 4.5, 'body' => 'Review saved for moderation',
            'user_id' => $user->id + 100, 'product_id' => $product->id + 100, 'is_approved' => true,
        ])->assertRedirect(route('products.show', $product).'#product-reviews')
            ->assertSessionHasNoErrors()->assertSessionHas('review_success');

        $this->assertDatabaseHas('reviews', [
            'user_id' => $user->id, 'product_id' => $product->id, 'rating' => 4.5,
            'body' => 'Review saved for moderation', 'is_approved' => false,
        ]);
        $this->withCookie(config('session.cookie'), session()->getId())->get(route('products.show', $product))
            ->assertOk()->assertSeeText('Đánh giá đã được lưu và đang chờ duyệt.')
            ->assertSeeText('Review saved for moderation')->assertSeeText('Chờ duyệt · Chỉ bạn nhìn thấy');
        Http::assertNothingSent();
    }

    public function test_a_saved_pending_review_is_visible_to_its_author_but_other_pending_reviews_are_hidden(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $product = Product::factory()->create();
        $otherProduct = Product::factory()->create();
        $product->reviews()->create(['user_id' => $user->id, 'rating' => 4.5, 'body' => 'My pending review']);
        $product->reviews()->create(['user_id' => $otherUser->id, 'rating' => 3, 'body' => 'Another private review']);
        $product->reviews()->create(['user_id' => $otherUser->id, 'rating' => 5, 'body' => 'Public approved review', 'is_approved' => true]);
        $otherProduct->reviews()->create(['user_id' => $user->id, 'rating' => 4, 'body' => 'Different product private review']);

        $this->actingAs($user)->get(route('products.show', $product))->assertOk()
            ->assertSeeText('My pending review')->assertSeeText('Chờ duyệt · Chỉ bạn nhìn thấy')
            ->assertSeeText('Public approved review')->assertDontSeeText('Another private review')
            ->assertDontSeeText('Different product private review');
    }

    public function test_guests_cannot_see_pending_reviews_or_their_media(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();
        $product->reviews()->create(['user_id' => $user->id, 'rating' => 4, 'body' => 'Private pending text', 'images' => ['https://example.test/private-image.png']]);

        $this->get(route('products.show', $product))->assertOk()
            ->assertDontSeeText('Private pending text')->assertDontSee('https://example.test/private-image.png');
    }

    public function test_guests_cannot_submit_a_review(): void
    {
        $product = Product::factory()->create();

        $this->postJson(route('reviews.store', $product), ['rating' => 5])->assertUnauthorized();

        $this->assertDatabaseCount('reviews', 0);
        Http::assertNothingSent();
    }

    public function test_a_customer_without_a_completed_purchase_cannot_submit_a_review(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();

        $this->actingAs($user)->postJson(route('reviews.store', $product), ['rating' => 5])
            ->assertUnprocessable()->assertJsonValidationErrors('review');

        $this->assertDatabaseCount('reviews', 0);
        Http::assertNothingSent();
    }

    public function test_an_unfinished_order_does_not_allow_reviews(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();
        $this->purchase($user, $product, 'confirmed');

        $this->actingAs($user)->postJson(route('reviews.store', $product), ['rating' => 5])
            ->assertUnprocessable()->assertJsonValidationErrors('review');

        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_another_customers_completed_order_does_not_allow_reviews(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $product = Product::factory()->create();
        $this->purchase($otherUser, $product);

        $this->actingAs($user)->postJson(route('reviews.store', $product), ['rating' => 5])
            ->assertUnprocessable()->assertJsonValidationErrors('review');

        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_buying_a_different_product_does_not_allow_a_review(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();
        $this->purchase($user, Product::factory()->create());

        $this->actingAs($user)->postJson(route('reviews.store', $product), ['rating' => 5])
            ->assertUnprocessable()->assertJsonValidationErrors('review');

        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_inactive_products_cannot_receive_new_reviews(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['is_active' => false]);
        $this->purchase($user, $product);

        $this->actingAs($user)->postJson(route('reviews.store', $product), ['rating' => 5])->assertNotFound();

        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_only_buyers_see_the_review_form_and_custom_media_pickers(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();
        $this->purchase($user, $product);

        $this->actingAs($user)->get(route('products.show', $product))->assertOk()
            ->assertSee('data-review-form', false)->assertSeeText('Chọn hình ảnh')->assertSeeText('Chọn video')
            ->assertSee('enctype="multipart/form-data"', false);
    }

    public function test_non_buyers_see_the_purchase_requirement_instead_of_a_form_that_would_fail(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();

        $this->actingAs($user)->get(route('products.show', $product))->assertOk()
            ->assertDontSee('data-review-form', false)->assertSeeText('Bạn có thể gửi đánh giá sau khi đơn mua sản phẩm này được giao hoàn tất.');
    }

    public function test_invalid_reviews_return_to_the_form_and_preserve_the_written_body(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();
        $this->purchase($user, $product);

        $this->actingAs($user)->post(route('reviews.store', $product), ['body' => 'Keep this written review'])
            ->assertRedirect(route('products.show', $product).'#product-reviews')->assertSessionHasErrors('rating');

        $response = $this->withCookie(config('session.cookie'), session()->getId())->get(route('products.show', $product));
        $response->assertOk()->assertSeeText('Vui lòng chọn số sao cho đánh giá.')->assertSeeText('Keep this written review');
        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_review_images_are_uploaded_and_persisted_with_the_review(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();
        $this->purchase($user, $product);
        Http::fake(['https://api.cloudinary.com/v1_1/review-test/image/upload' => Http::response(['secure_url' => 'https://example.test/review-photo.png'])]);

        $this->actingAs($user)->post(route('reviews.store', $product), ['rating' => 5, 'images' => [UploadedFile::fake()->image('review.png', 100, 100)]])
            ->assertSessionHasNoErrors()->assertSessionHas('review_success');

        $review = Review::query()->firstOrFail();
        $this->assertSame(['https://example.test/review-photo.png'], $review->images);
        $this->assertFalse($review->is_approved);
        Http::assertSent(fn (Request $request): bool => collect($request->data())->pluck('contents', 'name')->get('folder') === 'reviews/images');
        Http::assertSentCount(1);
    }

    public function test_a_review_video_is_uploaded_and_persisted(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();
        $this->purchase($user, $product);
        Http::fake(['https://api.cloudinary.com/v1_1/review-test/video/upload' => Http::response(['secure_url' => 'https://example.test/review-video.mp4'])]);

        $this->actingAs($user)->post(route('reviews.store', $product), ['rating' => 4, 'video' => UploadedFile::fake()->create('review.mp4', 10, 'video/mp4')])
            ->assertSessionHasNoErrors()->assertSessionHas('review_success');

        $this->assertDatabaseHas('reviews', ['video_url' => 'https://example.test/review-video.mp4', 'user_id' => $user->id]);
        Http::assertSent(fn (Request $request): bool => collect($request->data())->pluck('contents', 'name')->get('folder') === 'reviews/videos');
        Http::assertSentCount(1);
    }

    public function test_media_upload_failures_are_shown_at_the_form_without_saving_a_partial_review(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();
        $this->purchase($user, $product);
        Http::fake(['https://api.cloudinary.com/v1_1/review-test/image/upload' => Http::response([], 500)]);

        $this->actingAs($user)->post(route('reviews.store', $product), ['rating' => 5, 'body' => 'Preserve this review', 'images' => [UploadedFile::fake()->image('review.jpg')]])
            ->assertRedirect(route('products.show', $product).'#product-reviews')->assertSessionHasErrors('images');

        $this->assertDatabaseCount('reviews', 0);
        $this->withCookie(config('session.cookie'), session()->getId())->get(route('products.show', $product))
            ->assertOk()->assertSeeText('Chưa gửi được đánh giá')->assertSeeText('Preserve this review');
        Http::assertSentCount(1);
    }

    #[DataProvider('invalidRatings')]
    public function test_invalid_star_values_are_rejected(mixed $rating): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();
        $this->purchase($user, $product);

        $this->actingAs($user)->postJson(route('reviews.store', $product), ['rating' => $rating])
            ->assertUnprocessable()->assertJsonValidationErrors('rating');

        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_more_than_five_images_are_rejected_before_uploading(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();
        $this->purchase($user, $product);
        $images = array_map(fn (int $index): UploadedFile => UploadedFile::fake()->image('photo-'.$index.'.jpg'), range(1, 6));

        $this->actingAs($user)->postJson(route('reviews.store', $product), ['rating' => 5, 'images' => $images])
            ->assertUnprocessable()->assertJsonValidationErrors('images');

        $this->assertDatabaseCount('reviews', 0);
        Http::assertNothingSent();
    }

    public function test_oversized_images_are_rejected_before_uploading(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();
        $this->purchase($user, $product);

        $this->actingAs($user)->postJson(route('reviews.store', $product), ['rating' => 5, 'images' => [UploadedFile::fake()->image('photo.jpg')->size(4097)]])
            ->assertUnprocessable()->assertJsonValidationErrors('images.0');

        $this->assertDatabaseCount('reviews', 0);
        Http::assertNothingSent();
    }

    public function test_non_image_files_are_rejected_before_uploading(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();
        $this->purchase($user, $product);

        $this->actingAs($user)->postJson(route('reviews.store', $product), ['rating' => 5, 'images' => [UploadedFile::fake()->create('document.txt', 1, 'text/plain')]])
            ->assertUnprocessable()->assertJsonValidationErrors('images.0');

        $this->assertDatabaseCount('reviews', 0);
        Http::assertNothingSent();
    }

    public function test_oversized_videos_are_rejected_before_uploading(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();
        $this->purchase($user, $product);

        $this->actingAs($user)->postJson(route('reviews.store', $product), ['rating' => 5, 'video' => UploadedFile::fake()->create('clip.mp4', 51201, 'video/mp4')])
            ->assertUnprocessable()->assertJsonValidationErrors('video');

        $this->assertDatabaseCount('reviews', 0);
        Http::assertNothingSent();
    }

    /** @return array<string, array{mixed}> */
    public static function invalidRatings(): array
    {
        return ['below minimum' => [0], 'above maximum' => [6], 'unsupported fraction' => [3.2], 'not numeric' => ['great']];
    }

    private function purchase(User $user, Product $product, string $status = 'completed'): void
    {
        $order = OrderFactory::new()->for($user)->create([
            'order_number' => 'REVIEW-'.fake()->unique()->numerify('########'), 'status' => $status,
            'customer_name' => $user->name, 'customer_phone' => '0900000000', 'shipping_address' => 'Test address',
            'subtotal' => 100000, 'total' => 100000,
        ]);
        OrderItemFactory::new()->for($order)->for($product)->create([
            'sku' => $product->sku, 'product_name' => $product->name,
            'quantity' => 1, 'unit_price' => 100000, 'line_total' => 100000,
        ]);
    }
}
