<?php

namespace App\Events;

use App\Models\Comment;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CommentReceived implements ShouldBroadcast
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(
        public Comment $comment
    ) {}

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel(
                'instagram.account.' .
                    $this->comment->instagram_account_id
            ),
        ];
    }

    public function broadcastAs(): string
    {
        return 'comment.received';
    }

    public function broadcastWith(): array
    {
        return [
            'comment' => [
                'id' => $this->comment->id,

                'instagram_account_id' =>
                $this->comment->instagram_account_id,

                'external_id' =>
                $this->comment->external_id,

                'media_external_id' =>
                $this->comment->media_external_id,

                'media_type' =>
                $this->comment->media_type,

                'author_username' =>
                $this->comment->author_username,

                'author_name' =>
                $this->comment->author_name,

                'body' =>
                $this->comment->body,

                'status' =>
                $this->comment->status,

                'received_at' =>
                $this->comment->received_at,
            ],
        ];
    }
}
