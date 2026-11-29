<?php

use App\Models\Conversation;
use App\Models\InstagramAccount;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel(
    'instagram.account.{accountId}',
    function ($user, $accountId) {
        $account = InstagramAccount::find($accountId);

        if (!$account) {
            return false;
        }

        return $account->users()
            ->where('users.id', $user->id)
            ->exists();
    }
);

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
