<?php

namespace App\Services\Instagram;

use App\Models\Conversation;
use App\Models\InstagramAccount;
use App\Models\Message;
use Illuminate\Support\Facades\DB;

class MessageService
{
    public function createIncoming(
        InstagramAccount $account,
        Conversation $conversation,
        array $data
    ): Message {
        return $this->create(
            $account,
            $conversation,
            array_merge($data, [
                'direction' => 'incoming',
                'is_from_webhook' => true,
                'status' => $data['status'] ?? 'received',
            ])
        );
    }

    public function createOutgoing(
        InstagramAccount $account,
        Conversation $conversation,
        array $data
    ): Message {
        return $this->create(
            $account,
            $conversation,
            array_merge($data, [
                'direction' => 'outgoing',
                'status' => $data['status'] ?? 'queued',
            ])
        );
    }

    private function create(
        InstagramAccount $account,
        Conversation $conversation,
        array $data
    ): Message {
        if ($conversation->instagram_account_id !== $account->id) {
            throw new \InvalidArgumentException(
                'Conversation does not belong to this Instagram account.'
            );
        }

        return DB::transaction(function () use (
            $account,
            $conversation,
            $data
        ) {
            $externalId = $data['external_id'] ?? null;

            /*
             * فقط زمانی که Provider external_id دارد،
             * از ایجاد duplicate جلوگیری می‌کنیم.
             */
            if ($externalId) {
                $existing = Message::where(
                    'instagram_account_id',
                    $account->id
                )
                    ->where('external_id', $externalId)
                    ->first();

                if ($existing) {
                    return $existing;
                }
            }

            $message = Message::create([
                'conversation_id' => $conversation->id,
                'instagram_account_id' => $account->id,

                // برای پیام queued باید null باشد.
                'external_id' => $externalId,

                'sender_external_id' =>
                $data['sender_external_id'],

                'recipient_external_id' =>
                $data['recipient_external_id'],

                'direction' =>
                $data['direction'],

                'type' =>
                $data['type'] ?? 'text',

                'body' =>
                $data['body'] ?? null,

                'media_url' =>
                $data['media_url'] ?? null,

                'status' =>
                $data['status'],

                'is_from_webhook' =>
                $data['is_from_webhook'] ?? false,

                'sent_at' =>
                $data['sent_at'] ?? null,

                'delivered_at' =>
                $data['delivered_at'] ?? null,

                'read_at' =>
                $data['read_at'] ?? null,

                'metadata' =>
                $data['metadata'] ?? null,
            ]);

            $preview = $message->body
                ?? '[' . $message->type . ']';

            $conversation->update([
                'last_message_at' =>
                $message->sent_at ?? $message->created_at,

                'last_message_preview' =>
                $preview,

                'unread_count' =>
                $message->direction === 'incoming'
                    ? $conversation->unread_count + 1
                    : $conversation->unread_count,
            ]);

            return $message->refresh();
        });
    }
}
