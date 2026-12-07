<?php

use App\Models\ChatConversation;
use App\Models\User;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function (?User $user, string $id): bool {
    return $user !== null && (int) $user->id === (int) $id;
});

Broadcast::channel('chat.admin', function (?User $user): bool {
    return $user?->role === 'admin';
});

Broadcast::channel('chat.conversations.{conversationId}', function (?User $user, string $conversationId): bool {
    if (! $user || ! in_array($user->role, ['admin', 'customer'], true)) {
        return false;
    }

    $conversation = ChatConversation::query()->find($conversationId);

    if (! $conversation) {
        return false;
    }

    return $user->role === 'admin'
        || ($user->role === 'customer' && (int) $conversation->user_id === (int) $user->id);
});
