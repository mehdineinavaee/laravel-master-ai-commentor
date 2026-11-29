<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageReceived implements ShouldBroadcast
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(
        public Message $message
    ) {}

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel(
                'instagram.conversation.' .
                    $this->message->conversation_id
            ),
        ];
    }

    public function broadcastAs(): string
    {
        return 'message.received';
    }

    public function broadcastWith(): array
    {
        return [
            'message' => [
                'id' =>
                $this->message->id,

                'conversation_id' =>
                $this->message->conversation_id,

                'instagram_account_id' =>
                $this->message->instagram_account_id,

                'external_id' =>
                $this->message->external_id,

                'sender_external_id' =>
                $this->message->sender_external_id,

                'recipient_external_id' =>
                $this->message->recipient_external_id,

                'direction' =>
                $this->message->direction,

                'type' =>
                $this->message->type,

                'body' =>
                $this->message->body,

                'media_url' =>
                $this->message->media_url,

                'media' =>
                $this->buildMedia(),

                'status' =>
                $this->message->status,

                'sent_at' =>
                $this->message->sent_at,

                'ai_generated' => (bool) data_get(
                    $this->message->metadata,
                    'ai_generated',
                    false
                ),
            ],
        ];
    }

    private function buildMedia(): ?array
    {
        if (
            $this->message->type === 'text' ||
            !$this->message->media_url
        ) {
            return null;
        }

        $metadata = is_array(
            $this->message->metadata
        )
            ? $this->message->metadata
            : [];

        return array_filter(
            [
                'url' =>
                $this->message->media_url,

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
            ],
            fn($value) => $value !== null
        );
    }
}
