<?php

namespace App\Jobs;

use App\Models\Message;
use App\Services\AI\AIService;
use App\Services\Instagram\MessageService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Throwable;

class GenerateAIResponseJob implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public int $backoff = 10;

    public function __construct(
        public int $messageId
    ) {}

    public function handle(
        AIService $aiService,
        MessageService $messageService
    ): void {
        $message = Message::with([
            'conversation.instagramAccount',
        ])->findOrFail($this->messageId);

        /*
         * فقط پیام متنی دارای body قابل پردازش است.
         */
        if (
            $message->type !== 'text' ||
            blank($message->body)
        ) {
            return;
        }

        /*
         * پیام AI نباید دوباره باعث اجرای AI شود.
         */
        if (
            (bool) data_get(
                $message->metadata,
                'ai_generated',
                false
            )
        ) {
            return;
        }

        /*
         * فقط این دو نوع پیام می‌توانند AI را تحریک کنند:
         *
         * 1. پیام incoming مشتری
         * 2. پیام outgoing دستی اپراتور
         */
        $isIncoming =
            $message->direction === 'incoming';

        $isManualOutgoing =
            $message->direction === 'outgoing';

        if (
            !$isIncoming &&
            !$isManualOutgoing
        ) {
            return;
        }

        $conversation = $message->conversation;
        $account = $conversation->instagramAccount;

        if (!$account || !$account->auto_reply) {
            return;
        }

        /*
         * اگر قبلاً برای این پیام پاسخ AI ساخته شده،
         * دوباره تولید نکن.
         */
        $aiResponseExists = Message::query()
            ->where(
                'conversation_id',
                $conversation->id
            )
            ->where(
                'direction',
                'outgoing'
            )
            ->whereJsonContains(
                'metadata->source_message_id',
                $message->id
            )
            ->exists();

        if ($aiResponseExists) {
            return;
        }

        /*
         * تنظیمات AI مربوط به مالک Instagram Account است.
         */
        $user = $account->owner;

        if (!$user) {
            return;
        }

        /*
         * تولید پاسخ AI
         */
        $response = $aiService->generateResponse(
            $user,
            $message->body,
            $conversation
        );

        if (blank($response)) {
            return;
        }

        /*
         * ایجاد پیام خروجی AI
         */
        $outgoingMessage = $messageService->createOutgoing(
            $account,
            $conversation,
            [
                'sender_external_id' =>
                $account->external_id,

                'recipient_external_id' =>
                $conversation->participant_external_id,

                'type' =>
                'text',

                'body' =>
                $response,

                'status' =>
                'queued',

                'metadata' => [
                    'ai_generated' =>
                    true,

                    'source_message_id' =>
                    $message->id,
                ],
            ]
        );

        SendInstagramMessageJob::dispatch(
            $outgoingMessage->id
        );
    }

    public function failed(
        Throwable $exception
    ): void {
        report($exception);
    }
}
