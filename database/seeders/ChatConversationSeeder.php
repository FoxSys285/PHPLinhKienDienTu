<?php

namespace Database\Seeders;

use App\Models\ChatConversation;
use App\Models\ChatMessage;
use Illuminate\Database\Seeder;

class ChatConversationSeeder extends Seeder
{
    public function run(): void
    {
        $conversation = ChatConversation::factory()->create();
        $conversation->messages()->create([
            'sender_type' => ChatMessage::SENDER_CUSTOMER,
            'body' => 'Tôi cần tư vấn chọn linh kiện cho dự án của mình.',
        ]);

        $reply = $conversation->messages()->create([
            'sender_type' => ChatMessage::SENDER_ADMIN,
            'body' => 'Chào bạn, cửa hàng có thể hỗ trợ bạn chọn linh kiện phù hợp.',
        ]);

        $conversation->update(['last_message_at' => $reply->created_at]);
    }
}
