<?php

namespace App\Http\Controllers\Admin;

use App\Events\ChatMessageSent;
use App\Http\Controllers\Controller;
use App\Models\ChatConversation;
use App\Models\ChatMessage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class ChatController extends Controller
{
    public function index(): View
    {
        return view('admin.chat.index');
    }

    public function conversations(Request $request): JsonResponse
    {
        $conversationPage = ChatConversation::query()
            ->with('latestMessage:id,chat_conversation_id,sender_type,body,created_at')
            ->withCount(['messages as unread_count' => function (Builder $query): void {
                $query->where('sender_type', ChatMessage::SENDER_CUSTOMER)->whereNull('read_at');
            }])
            ->whereNotNull('user_id')
            ->whereHas('messages')
            ->orderByDesc('last_message_at')
            ->orderByDesc('id')
            ->paginate(50, ['*'], 'page', max(1, $request->integer('page', 1)));

        return response()->json([
            'conversations' => $conversationPage->getCollection()->map(fn (ChatConversation $conversation): array => [
                'id' => $conversation->id,
                'name' => $conversation->customer_name,
                'email' => $conversation->customer_email,
                'preview' => $conversation->latestMessage?->body ?? '',
                'last_message_at' => $conversation->last_message_at?->toIso8601String(),
                'unread_count' => $conversation->unread_count,
            ])->values(),
            'has_more' => $conversationPage->hasMorePages(),
            'next_page' => $conversationPage->currentPage() + 1,
        ]);
    }

    public function messages(ChatConversation $conversation): JsonResponse
    {
        $messages = $conversation->messages()
            ->latest('id')
            ->limit(100)
            ->get()
            ->reverse()
            ->values();

        return response()->json([
            'messages' => $messages->map(fn (ChatMessage $message): array => $message->toChatPayload()),
        ]);
    }

    public function markRead(ChatConversation $conversation): JsonResponse
    {
        $conversation->messages()
            ->where('sender_type', ChatMessage::SENDER_CUSTOMER)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json(['ok' => true]);
    }

    public function store(Request $request, ChatConversation $conversation): JsonResponse
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ], [
            'message.required' => 'Vui lòng nhập tin nhắn.',
            'message.string' => 'Tin nhắn không hợp lệ.',
            'message.max' => 'Tin nhắn không được dài quá 2.000 ký tự.',
        ]);

        $message = $conversation->messages()->create([
            'sender_type' => ChatMessage::SENDER_ADMIN,
            'sender_id' => $request->user()->id,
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
}
