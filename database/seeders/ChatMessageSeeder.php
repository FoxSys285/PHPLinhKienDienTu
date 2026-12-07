<?php

namespace Database\Seeders;

use App\Models\ChatConversation;
use App\Models\ChatMessage;
use Illuminate\Database\Seeder;

class ChatMessageSeeder extends Seeder
{
    public function run(): void
    {
        $conversation = ChatConversation::query()->first() ?? ChatConversation::factory()->create();
        $message = ChatMessage::factory()->for($conversation, 'conversation')->create();

        $conversation->update(['last_message_at' => $message->created_at]);
    }
}
