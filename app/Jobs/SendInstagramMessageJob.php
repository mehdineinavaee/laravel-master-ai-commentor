<?php

namespace App\Jobs;

use App\Events\MessageStatusUpdated;
use App\Models\Message;
use App\Services\Instagram\InstagramService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use RuntimeException;
use Throwable;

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

        broadcast(
            new MessageStatusUpdated(
                $message->refresh()
            )
        );

        /*
         * اطلاعات Media / Message
         * از metadata خوانده می‌شود.
         */
        $metadata = is_array($message->metadata)
            ? $message->metadata
            : [];

        $options = [
            'type' =>
            $message->type ?? 'text',

            'media_url' =>
            $message->media_url,

            'filename' =>
            $metadata['filename'] ?? null,

            'mime_type' =>
            $metadata['mime_type'] ?? null,

            'size' =>
            $metadata['size'] ?? null,

            'width' =>
            $metadata['width'] ?? null,

            'height' =>
            $metadata['height'] ?? null,

            'duration' =>
            $metadata['duration'] ?? null,
        ];

        /*
         * ارسال به Provider
         */
        $result = $instagramService->sendMessage(
            $account,
            $conversation->participant_external_id,
            $message->body ?? '',
            $options
        );

        /*
         * اگر Provider موفق نبود،
         * Queue باید retry کند.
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

            'metadata' => array_merge(
                $metadata,
                [
                    'provider_response' => $result,
                ]
            ),
        ]);

        broadcast(
            new MessageStatusUpdated(
                $message->refresh()
            )
        );

        /*
         * در Fake Provider، lifecycle بعد از sent
         * به‌صورت مصنوعی شبیه‌سازی می‌شود.
         *
         * Provider واقعی بعداً وضعیت‌های واقعی را
         * از Webhook/API خواهد داد.
         */
        if (config('instagram.provider') === 'fake') {
            FakeInstagramMessageStatusJob::dispatch(
                $message->id
            )->delay(
                now()->addSeconds(2)
            );
        }
    }

    public function failed(
        Throwable $exception
    ): void {
        $message = Message::find($this->messageId);

        if ($message) {
            $metadata = is_array($message->metadata)
                ? $message->metadata
                : [];

            $message->update([
                'status' => 'failed',

                'metadata' => array_merge(
                    $metadata,
                    [
                        'error' =>
                        $exception->getMessage(),
                    ],
                ),
            ]);

            broadcast(
                new MessageStatusUpdated(
                    $message->refresh()
                )
            );
        }

        report($exception);
    }
}
