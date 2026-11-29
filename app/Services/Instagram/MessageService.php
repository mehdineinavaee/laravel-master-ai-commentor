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
        if (
            $conversation->instagram_account_id !==
            $account->id
        ) {
            throw new \InvalidArgumentException(
                'Conversation does not belong to this Instagram account.'
            );
        }

        $type = $data['type'] ?? 'text';

        $metadata = $this->normalizeMetadata(
            $data['metadata'] ?? []
        );

        return DB::transaction(
            function () use (
                $account,
                $conversation,
                $data,
                $type,
                $metadata
            ) {
                $externalId =
                    $data['external_id'] ?? null;

                /*
                 * Webhook ممکن است یک Message را
                 * بیش از یک بار ارسال کند.
                 */
                if ($externalId) {
                    $existing = Message::query()
                        ->where(
                            'instagram_account_id',
                            $account->id
                        )
                        ->where(
                            'external_id',
                            $externalId
                        )
                        ->first();

                    if ($existing) {
                        return $existing;
                    }
                }

                $message = Message::create([
                    'conversation_id' =>
                    $conversation->id,

                    'instagram_account_id' =>
                    $account->id,

                    'external_id' =>
                    $externalId,

                    'sender_external_id' =>
                    $data['sender_external_id'],

                    'recipient_external_id' =>
                    $data['recipient_external_id'],

                    'direction' =>
                    $data['direction'],

                    'type' =>
                    $type,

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
                    $metadata,
                ]);

                /*
                 * Preview گفتگو
                 */
                $preview = $this->buildPreview(
                    $message
                );

                $conversation->update([
                    'last_message_at' =>
                    $message->sent_at ??
                        $message->created_at,

                    'last_message_preview' =>
                    $preview,

                    'unread_count' =>
                    $message->direction === 'incoming'
                        ? $conversation->unread_count + 1
                        : $conversation->unread_count,
                ]);

                return $message->refresh();
            }
        );
    }

    private function normalizeMetadata(
        mixed $metadata
    ): array {
        if (!is_array($metadata)) {
            return [];
        }

        return array_filter(
            [
                'filename' =>
                $metadata['filename'] ?? null,

                'mime_type' =>
                $metadata['mime_type'] ?? null,

                'size' =>
                isset($metadata['size'])
                    ? (int) $metadata['size']
                    : null,

                'extension' =>
                $metadata['extension'] ?? null,

                'width' =>
                isset($metadata['width'])
                    ? (int) $metadata['width']
                    : null,

                'height' =>
                isset($metadata['height'])
                    ? (int) $metadata['height']
                    : null,

                'duration' =>
                isset($metadata['duration'])
                    ? (float) $metadata['duration']
                    : null,

                'ai_generated' =>
                isset($metadata['ai_generated'])
                    ? (bool) $metadata['ai_generated']
                    : null,

                'source_message_id' =>
                isset($metadata['source_message_id'])
                    ? (int) $metadata['source_message_id']
                    : null,
            ],
            fn($value) => $value !== null
        );
    }


    private function buildPreview(
        Message $message
    ): string {
        if (
            $message->type === 'text' &&
            filled($message->body)
        ) {
            return $message->body;
        }

        return match ($message->type) {
            'image' => '[تصویر]',
            'video' => '[ویدئو]',
            'audio' => '[صوت]',
            'attachment' => '[فایل]',
            default => '[پیام]',
        };
    }

    public function markConversationAsRead(
        InstagramAccount $account,
        Conversation $conversation
    ): void {
        if (
            $conversation->instagram_account_id !==
            $account->id
        ) {
            throw new \InvalidArgumentException(
                'Conversation does not belong to this Instagram account.'
            );
        }

        DB::transaction(
            function () use ($conversation) {
                Message::query()
                    ->where(
                        'conversation_id',
                        $conversation->id
                    )
                    ->where(
                        'direction',
                        'incoming'
                    )
                    ->whereNull('read_at')
                    ->update([
                        'read_at' => now(),
                        'status' => 'read',
                    ]);

                $conversation->update([
                    'unread_count' => 0,
                ]);
            }
        );
    }
}
