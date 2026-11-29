<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessInstagramCommentWebhookJob;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InstagramCommentWebhookController extends Controller
{
    public function store(
        Request $request
    ): JsonResponse {
        $payload = $request->validate([
            'account_external_id' => [
                'required',
                'string',
                'max:150',
            ],

            'comment_external_id' => [
                'required',
                'string',
                'max:150',
            ],

            'media_external_id' => [
                'required',
                'string',
                'max:150',
            ],

            'media_type' => [
                'nullable',
                'string',
                'in:post,reel,story,live',
            ],

            'parent_external_id' => [
                'nullable',
                'string',
                'max:150',
            ],

            'author_external_id' => [
                'required',
                'string',
                'max:150',
            ],

            'author_username' => [
                'nullable',
                'string',
                'max:100',
            ],

            'author_name' => [
                'nullable',
                'string',
                'max:150',
            ],

            'author_profile_picture' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'body' => [
                'nullable',
                'string',
                'max:2200',
            ],

            'like_count' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'metadata' => [
                'nullable',
                'array',
            ],

            'sent_at' => [
                'nullable',
                'date',
            ],
        ]);

        /*
         * Webhook فقط Queue را dispatch می‌کند.
         */
        ProcessInstagramCommentWebhookJob::dispatch(
            $payload
        );

        return response()->json([
            'status' => true,
            'message' => 'Comment webhook accepted.',
        ], 202);
    }
}
