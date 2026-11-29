<?php

namespace App\Services\Comment;

use App\Models\Comment;
use App\Models\InstagramAccount;
use App\Models\User;
use App\Services\Instagram\Contracts\InstagramProvider;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class CommentService
{
    public function __construct(
        protected InstagramProvider $provider
    ) {}

    /*
     * فهرست کامنت‌های اکانت‌های قابل دسترس کاربر.
     */
    public function listForUser(
        User $user,
        array $filters = []
    ) {
        $accountIds = $this->accessibleAccountIds($user);

        return Comment::query()
            ->whereIn(
                'instagram_account_id',
                $accountIds
            )
            ->when(
                isset($filters['account_id']),
                fn(Builder $query) =>
                $query->where(
                    'instagram_account_id',
                    $filters['account_id']
                )
            )
            ->when(
                isset($filters['status']),
                fn(Builder $query) =>
                $query->where('status', $filters['status'])
            )
            ->when(
                isset($filters['media_type']),
                fn(Builder $query) =>
                $query->where(
                    'media_type',
                    $filters['media_type']
                )
            )
            ->when(
                !empty($filters['search']),
                function (Builder $query) use ($filters) {
                    $term = '%' . $filters['search'] . '%';

                    $query->where(function (
                        Builder $q
                    ) use ($term) {
                        $q->where('body', 'like', $term)
                            ->orWhere(
                                'author_username',
                                'like',
                                $term
                            );
                    });
                }
            )
            ->with(
                'instagramAccount:id,username,display_name'
            )
            ->orderByDesc('received_at')
            ->orderByDesc('id')
            ->paginate($filters['per_page'] ?? 15);
    }

    /*
     * آمار کلی برای کارت‌های بالای صفحه کامنت‌ها.
     */
    public function statsForUser(User $user): array
    {
        $accountIds = $this->accessibleAccountIds($user);

        $base = Comment::query()
            ->whereIn(
                'instagram_account_id',
                $accountIds
            );

        return [
            'total' => (clone $base)->count(),

            'replied' => (clone $base)
                ->where('status', 'replied')
                ->count(),

            'auto_replied' => (clone $base)
                ->where('is_auto_replied', true)
                ->count(),

            'pending' => (clone $base)
                ->where('status', 'pending')
                ->count(),

            'hidden' => (clone $base)
                ->where('status', 'hidden')
                ->count(),

            'spam' => (clone $base)
                ->where('status', 'spam')
                ->count(),
        ];
    }

    /*
     * ارسال پاسخ دستی به کامنت.
     */
    public function reply(
        Comment $comment,
        string $replyBody,
        bool $isAiReply = false
    ): Comment {
        $account = $comment->instagramAccount;

        $result = $this->provider->sendCommentReply(
            $account,
            $comment->external_id,
            $replyBody
        );

        return DB::transaction(
            function () use ($comment, $replyBody, $isAiReply, $result) {
                $comment->update([
                    'status' => 'replied',

                    'reply_body' =>
                    $replyBody,

                    'replied_at' =>
                    now(),

                    'is_ai_reply' =>
                    $isAiReply,

                    'metadata' =>
                    array_merge(
                        $comment->metadata ?? [],
                        [
                            'reply_result' => $result,
                        ]
                    ),
                ]);

                return $comment->fresh();
            }
        );
    }

    public function updateStatus(
        Comment $comment,
        string $status
    ): Comment {
        $comment->update([
            'status' => $status,
        ]);

        return $comment->fresh();
    }

    public function delete(Comment $comment): void
    {
        $comment->delete();
    }

    public function accessibleAccountIds(User $user): array
    {
        return InstagramAccount::query()
            ->where(
                'owner_user_id',
                $user->id
            )
            ->orWhereHas(
                'users',
                fn(Builder $query) =>
                $query->where('users.id', $user->id)
            )
            ->pluck('id')
            ->all();
    }
}
