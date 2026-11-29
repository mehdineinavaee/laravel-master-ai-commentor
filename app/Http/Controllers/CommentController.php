<?php

namespace App\Http\Controllers;

use App\Jobs\ReplyToCommentJob;
use App\Models\Comment;
use App\Services\Comment\CommentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    public function __construct(
        protected CommentService $commentService
    ) {}

    public function index(Request $request): JsonResponse
    {
        Gate::authorize('viewAny', Comment::class);

        $comments = $this->commentService->listForUser(
            $request->user(),
            [
                'account_id' =>
                $request->query('account_id'),

                'status' =>
                $request->query('status'),

                'media_type' =>
                $request->query('media_type'),

                'search' =>
                $request->query('search'),

                'per_page' =>
                $request->integer('per_page', 15),
            ]
        );

        return response()->json([
            'status' => true,
            'data' => $comments,
        ]);
    }

    public function stats(Request $request): JsonResponse
    {
        Gate::authorize('viewAny', Comment::class);

        return response()->json([
            'status' => true,
            'data' =>
            $this->commentService->statsForUser(
                $request->user()
            ),
        ]);
    }

    public function reply(
        Request $request,
        Comment $comment
    ): JsonResponse {
        Gate::authorize('reply', $comment);

        $data = $request->validate([
            'body' => [
                'required',
                'string',
                'max:2200',
            ],
        ]);

        $comment = $this->commentService->reply(
            $comment,
            $data['body']
        );

        return response()->json([
            'status' => true,
            'message' => 'پاسخ با موفقیت ارسال شد.',
            'data' => $comment,
        ]);
    }

    public function aiReply(
        Request $request,
        Comment $comment
    ): JsonResponse {
        Gate::authorize('reply', $comment);

        ReplyToCommentJob::dispatch(
            $comment->id,
            null,
            true
        );

        return response()->json([
            'status' => true,
            'message' => 'تولید پاسخ با هوش مصنوعی در صف انجام گرفت.',
        ], 202);
    }

    public function updateStatus(
        Request $request,
        Comment $comment
    ): JsonResponse {
        Gate::authorize('updateStatus', $comment);

        $data = $request->validate([
            'status' => [
                'required',
                'string',
                'in:pending,replied,hidden,deleted,spam',
            ],
        ]);

        $comment = $this->commentService->updateStatus(
            $comment,
            $data['status']
        );

        return response()->json([
            'status' => true,
            'message' => 'وضعیت کامنت به‌روزرسانی شد.',
            'data' => $comment,
        ]);
    }

    public function destroy(
        Request $request,
        Comment $comment
    ): JsonResponse {
        Gate::authorize('delete', $comment);

        $this->commentService->delete($comment);

        return response()->json([
            'status' => true,
            'message' => 'کامنت حذف شد.',
        ]);
    }
}
