<?php

namespace App\Jobs;

use App\Events\CommentReceived;
use App\Models\Comment;
use App\Models\InstagramAccount;
use App\Services\Automation\AutomationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessInstagramCommentWebhookJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $tries = 3;

    public int $backoff = 10;

    public function __construct(
        public array $payload
    ) {}

    public function handle(
        AutomationService $automationService
    ): void {
        $account = InstagramAccount::query()
            ->where(
                'external_id',
                $this->payload['account_external_id']
            )
            ->firstOrFail();

        /*
         * کامنت تکراری را دوباره پردازش نکن.
         */
        $existingComment = Comment::query()
            ->where(
                'instagram_account_id',
                $account->id
            )
            ->where(
                'external_id',
                $this->payload['comment_external_id']
            )
            ->first();

        if ($existingComment) {
            return;
        }

        $metadata = $this->payload['metadata'] ?? [];

        $comment = Comment::create([
            'instagram_account_id' =>
            $account->id,

            'external_id' =>
            $this->payload['comment_external_id'],

            'media_external_id' =>
            $this->payload['media_external_id'],

            'media_type' =>
            $this->payload['media_type'] ?? 'post',

            'parent_external_id' =>
            $this->payload['parent_external_id'] ?? null,

            'author_external_id' =>
            $this->payload['author_external_id'],

            'author_username' =>
            $this->payload['author_username'] ?? null,

            'author_name' =>
            $this->payload['author_name'] ?? null,

            'author_profile_picture' =>
            $this->payload['author_profile_picture'] ?? null,

            'body' =>
            $this->payload['body'] ?? '',

            'status' =>
            'pending',

            'like_count' =>
            $this->payload['like_count'] ?? 0,

            'received_at' =>
            $this->payload['sent_at'] ?? now(),

            'metadata' =>
            $metadata,
        ]);

        CommentReceived::dispatch($comment);

        /*
         * اگر پاسخ خودکار این اکانت روشن باشد،
         * قانون مطابقت‌یافته را اجرا کن.
         */
        if (!$account->auto_reply) {
            return;
        }

        $rule = $automationService->matchRule(
            $account,
            (string) $comment->body,
            'comment'
        );

        if (!$rule) {
            return;
        }

        $automationService->markRuleMatched($rule);

        if ($rule->automation_id !== null) {
            $automation = $rule->automation;

            if ($automation && $automation->is_active) {
                $automationService->markAutomationRun(
                    $automation
                );
            }
        }

        ReplyToCommentJob::dispatch(
            $comment->id,
            $rule->id
        );
    }
}
