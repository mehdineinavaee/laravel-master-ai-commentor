<?php

namespace App\Events;

use App\Models\Conversation;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ConversationCreated implements ShouldBroadcast
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(
        public Conversation $conversation
    ) {}

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel(
                'instagram.account.' .
                    $this->conversation->instagram_account_id
            ),
        ];
    }

    public function broadcastAs(): string
    {
        return 'conversation.created';
    }

    public function broadcastWith(): array
    {
        return [
            'conversation' => [
                'id' => $this->conversation->id,
                'instagram_account_id' =>
                $this->conversation->instagram_account_id,
                'external_id' =>
                $this->conversation->external_id,
                'participant_external_id' =>
                $this->conversation->participant_external_id,
                'participant_username' =>
                $this->conversation->participant_username,
                'participant_name' =>
                $this->conversation->participant_name,
                'participant_profile_picture' =>
                $this->conversation->participant_profile_picture,
                'status' =>
                $this->conversation->status,
                'last_message_at' =>
                $this->conversation->last_message_at,
                'last_message_preview' =>
                $this->conversation->last_message_preview,
                'unread_count' =>
                $this->conversation->unread_count,
                'metadata' =>
                $this->conversation->metadata,
            ],
        ];
    }
}
