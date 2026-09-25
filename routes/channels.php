<?php

use App\Models\Conversation;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel(
    'instagram.conversation.{conversationId}',
    function ($user, $conversationId) {
        $conversation = Conversation::with('instagramAccount')
            ->find($conversationId);

        if (!$conversation) {
            return false;
        }

        return $conversation->instagramAccount
            ->users()
            ->where('users.id', $user->id)
            ->exists();
    }
);
