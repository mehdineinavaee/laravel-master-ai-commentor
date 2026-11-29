<?php

namespace App\Jobs;

use App\Models\AutomationRule;
use App\Models\Comment;
use App\Services\AI\AIService;
use App\Services\Comment\CommentService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Throwable;

class ReplyToCommentJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $tries = 3;

    public int $backoff = 10;

    public function __construct(
        public int $commentId,
        public ?int $ruleId,
        public bool $forceAi = false
    ) {}

    public function handle(
        AIService $aiService,
        CommentService $commentService
    ): void {
        $comment = Comment::with([
            'instagramAccount',
        ])->findOrFail($this->commentId);

        /*
         * به کامنت‌هایی که پاسخ داده شده‌اند
         * دوباره پاسخ نده.
         */
        if ($comment->status === 'replied') {
            return;
        }

        $account = $comment->instagramAccount;

        $rule = $this->ruleId
            ? AutomationRule::find($this->ruleId)
            : null;

        /*
         * پاسخ AI زمانی تولید می‌شود که صراحتاً
         * درخواست شده باشد یا قانون برای استفاده
         * از AI تنظیم شده باشد.
         */
        $useAi = $this->forceAi ||
            ($rule && ($rule->config['use_ai'] ?? false));

        if ($useAi) {
            $user = $account->owner;

            $replyBody = $aiService->generateCommentResponse(
                $user,
                (string) $comment->body
            );
        } else {
            $replyBody = $rule?->response;
        }

        if (blank($replyBody)) {
            return;
        }

        $updatedComment = $commentService->reply(
            $comment,
            (string) $replyBody,
            $useAi
        );

        /*
         * پاسخ از طریق قانون خودکار بوده است.
         */
        if ($rule) {
            $updatedComment->update([
                'is_auto_replied' => true,
            ]);
        }
    }

    public function failed(Throwable $exception): void
    {
        report($exception);
    }
}
