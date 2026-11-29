<?php

namespace App\Jobs;

use App\Events\ConversationCreated;
use App\Events\MessageReceived;
use App\Models\Conversation;
use App\Models\InstagramAccount;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Services\Instagram\MessageService;

class ProcessInstagramWebhookJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $tries = 3;

    public function __construct(
        public array $payload
    ) {}

    public function handle(
        MessageService $messageService
    ): void {
        $account = InstagramAccount::query()
            ->where(
                'external_id',
                $this->payload['account_external_id']
            )
            ->firstOrFail();

        $conversation = Conversation::query()
            ->where(
                'instagram_account_id',
                $account->id
            )
            ->where(
                'external_id',
                $this->payload['conversation_external_id']
            )
            ->first();

        $conversationCreated = false;

        if (!$conversation) {
            $type = $this->payload['type'] ?? 'text';

            $conversation = Conversation::create([
                'instagram_account_id' =>
                $account->id,

                'external_id' =>
                $this->payload['conversation_external_id'],

                'participant_external_id' =>
                $this->payload['sender_external_id'],

                'participant_username' =>
                null,

                'participant_name' =>
                null,

                'participant_profile_picture' =>
                null,

                'status' =>
                'open',

                'last_message_at' =>
                $this->payload['sent_at'] ?? now(),

                'last_message_preview' =>
                $this->buildPreview(
                    $type,
                    $this->payload['body'] ?? null
                ),

                'unread_count' =>
                0,

                'metadata' =>
                $this->payload['metadata'] ?? null,
            ]);

            $conversationCreated = true;
        }

        $message = $messageService->createIncoming(
            $account,
            $conversation,
            [
                'external_id' =>
                $this->payload['message_external_id'],

                'sender_external_id' =>
                $this->payload['sender_external_id'],

                'recipient_external_id' =>
                $this->payload['recipient_external_id'],

                'type' =>
                $this->payload['type'] ?? 'text',

                'body' =>
                $this->payload['body'] ?? null,

                'media_url' =>
                $this->payload['media_url'] ?? null,

                'status' =>
                'received',

                'sent_at' =>
                $this->payload['sent_at'] ?? now(),

                'metadata' =>
                $this->payload['metadata'] ?? null,
            ]
        );

        if ($conversationCreated) {
            ConversationCreated::dispatch(
                $conversation->refresh()
            );
        }

        MessageReceived::dispatch($message);

        /*
         * پردازش AI کاملاً مستقل از Webhook
         */
        GenerateAIResponseJob::dispatch(
            $message->id
        );
    }

    private function buildPreview(
        string $type,
        ?string $body
    ): string {
        if (
            $type === 'text' &&
            filled($body)
        ) {
            return $body;
        }

        return match ($type) {
            'image' =>
            '[تصویر]',

            'video' =>
            '[ویدئو]',

            'audio' =>
            '[صوت]',

            'attachment' =>
            '[فایل]',

            default =>
            '[پیام]',
        };
    }
}
