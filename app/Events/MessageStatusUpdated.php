<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageStatusUpdated implements ShouldBroadcast
{
    use Dispatchable, SerializesModels;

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
        return 'message.status.updated';
    }

    public function broadcastWith(): array
    {
        return [
            'message' => [
                'id' => $this->message->id,
                'conversation_id' => $this->message->conversation_id,
                'instagram_account_id' => $this->message->instagram_account_id,
                'external_id' => $this->message->external_id,
                'direction' => $this->message->direction,
                'type' => $this->message->type,
                'body' => $this->message->body,
                'status' => $this->message->status,
                'sent_at' => $this->message->sent_at,
                'delivered_at' => $this->message->delivered_at,
                'read_at' => $this->message->read_at,
                'ai_generated' => (bool) data_get(
                    $this->message->metadata,
                    'ai_generated',
                    false
                ),
            ],
        ];
    }
}
