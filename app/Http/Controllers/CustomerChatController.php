<?php

namespace App\Http\Controllers;

use App\Events\ChatMessageSent;
use App\Models\ChatConversation;
use App\Models\ChatMessage;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Throwable;

class CustomerChatController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $customer = $this->customer($request);
        $conversation = $this->conversation($customer);
        $messages = $conversation
            ? $conversation->messages()->latest('id')->limit(100)->get()->reverse()->values()
            : collect();

        return response()->json([
            'conversation_id' => $conversation?->id,
            'messages' => $messages->map(fn (ChatMessage $message): array => $message->toChatPayload())->values(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $customer = $this->customer($request);
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ], [
            'message.required' => 'Vui lòng nhập tin nhắn.',
            'message.string' => 'Tin nhắn không hợp lệ.',
            'message.max' => 'Tin nhắn không được dài quá 2.000 ký tự.',
        ]);

        $conversation = $this->conversation($customer, true);
        $message = $conversation->messages()->create([
            'sender_type' => ChatMessage::SENDER_CUSTOMER,
            'sender_id' => $customer->id,
            'body' => trim($data['message']),
        ]);

        $conversation->update(['last_message_at' => $message->created_at]);

        $messagePayload = $message->toChatPayload();

        try {
            event(new ChatMessageSent($conversation->id, $messagePayload));
        } catch (Throwable $exception) {
            report($exception);
        }

        return response()->json([
            'conversation_id' => $conversation->id,
            'message' => $messagePayload,
        ], 201);
    }

    private function customer(Request $request): User
    {
        $customer = $request->user();

        abort_unless($customer instanceof User && $customer->role === 'customer', 403, 'Vui lòng đăng nhập bằng tài khoản khách hàng để nhắn tin.');

        return $customer;
    }

    private function conversation(User $customer, bool $create = false): ?ChatConversation
    {
        $conversation = ChatConversation::query()->where('user_id', $customer->id)->first();

        if ($conversation || ! $create) {
            return $conversation;
        }

        return ChatConversation::query()->firstOrCreate(
            ['user_id' => $customer->id],
            [
                'token_hash' => hash('sha256', Str::random(64)),
                'customer_name' => $customer->name,
                'customer_email' => $customer->email,
            ],
        );
    }
}
