<?php

namespace App\Services\Instagram;

use App\Models\Conversation;
use App\Models\InstagramAccount;
use Illuminate\Support\Facades\DB;

class ConversationService
{
    public function findOrCreate(
        InstagramAccount $account,
        string $externalId,
        string $participantExternalId,
        array $data = []
    ): Conversation {
        return DB::transaction(function () use (
            $account,
            $externalId,
            $participantExternalId,
            $data
        ) {
            $conversation = Conversation::withTrashed()
                ->where('instagram_account_id', $account->id)
                ->where('external_id', $externalId)
                ->first();

            if ($conversation) {
                if ($conversation->trashed()) {
                    $conversation->restore();
                }

                $conversation->update([
                    'participant_external_id' =>
                    $participantExternalId,

                    'participant_username' =>
                    $data['participant_username']
                        ?? $conversation->participant_username,

                    'participant_name' =>
                    $data['participant_name']
                        ?? $conversation->participant_name,

                    'participant_profile_picture' =>
                    $data['participant_profile_picture']
                        ?? $conversation->participant_profile_picture,
                ]);

                return $conversation->refresh();
            }

            return Conversation::create([
                'instagram_account_id' => $account->id,
                'external_id' => $externalId,
                'participant_external_id' => $participantExternalId,
                'participant_username' =>
                $data['participant_username'] ?? null,
                'participant_name' =>
                $data['participant_name'] ?? null,
                'participant_profile_picture' =>
                $data['participant_profile_picture'] ?? null,
                'status' => $data['status'] ?? 'open',
                'last_message_at' =>
                $data['last_message_at'] ?? null,
                'last_message_preview' =>
                $data['last_message_preview'] ?? null,
                'unread_count' =>
                $data['unread_count'] ?? 0,
                'metadata' =>
                $data['metadata'] ?? null,
            ]);
        });
    }

    public function updateLastMessage(
        Conversation $conversation,
        string $preview,
        $sentAt = null,
        bool $incrementUnread = false
    ): Conversation {
        $conversation->update([
            'last_message_at' => $sentAt ?? now(),
            'last_message_preview' => $preview,
            'unread_count' => $incrementUnread
                ? $conversation->unread_count + 1
                : $conversation->unread_count,
        ]);

        return $conversation->refresh();
    }

    public function markAsRead(
        Conversation $conversation
    ): Conversation {
        $conversation->update([
            'unread_count' => 0,
        ]);

        return $conversation->refresh();
    }
}
