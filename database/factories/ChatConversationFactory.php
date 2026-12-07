<?php

namespace Database\Factories;

use App\Models\ChatConversation;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<ChatConversation>
 */
class ChatConversationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => null,
            'token_hash' => hash('sha256', Str::random(64)),
            'customer_name' => fake()->name(),
            'customer_email' => fake()->safeEmail(),
            'last_message_at' => now(),
        ];
    }
}
