<?php

namespace App\Jobs;

use App\Models\Message;
use App\Services\Instagram\InstagramService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use RuntimeException;
use Throwable;
use App\Events\MessageStatusUpdated;

class SendInstagramMessageJob implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public int $backoff = 10;

    public function __construct(
        public int $messageId
    ) {}

    public function handle(
        InstagramService $instagramService
    ): void {
        $message = Message::with([
            'conversation.instagramAccount',
        ])->findOrFail($this->messageId);

        $conversation = $message->conversation;
        $account = $conversation->instagramAccount;

        /*
         * پیام وارد مرحله ارسال شد.
         */
        $message->update([
            'status' => 'sending',
        ]);

        broadcast(new MessageStatusUpdated($message->refresh()));

        $result = $instagramService->sendMessage(
            $account,
            $conversation->participant_external_id,
            $message->body ?? ''
        );

        /*
         * اگر Provider موفق نبود،
         * Exception ایجاد می‌کنیم تا Queue retry کند.
         */
        if (!($result['success'] ?? false)) {
            throw new RuntimeException(
                'Instagram provider failed to send the message.'
            );
        }

        /*
         * external_id فقط از Provider گرفته می‌شود.
         */
        $message->update([
            'external_id' =>
            $result['external_message_id'] ?? null,

            'status' => 'sent',

            'sent_at' => now(),

            'metadata' => [
                'provider_response' => $result,
            ],
        ]);

        broadcast(new MessageStatusUpdated($message->refresh()));
    }

    public function failed(Throwable $exception): void
    {
        $message = Message::find($this->messageId);

        if ($message) {
            $message->update([
                'status' => 'failed',
                'metadata' => [
                    'error' => $exception->getMessage(),
                ],
            ]);

            broadcast(new MessageStatusUpdated($message->refresh()));
        }

        report($exception);
    }
}
