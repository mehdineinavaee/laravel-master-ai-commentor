<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessInstagramWebhookJob;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InstagramWebhookController extends Controller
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

            'conversation_external_id' => [
                'required',
                'string',
                'max:150',
            ],

            'message_external_id' => [
                'required',
                'string',
                'max:150',
            ],

            'sender_external_id' => [
                'required',
                'string',
                'max:150',
            ],

            'recipient_external_id' => [
                'required',
                'string',
                'max:150',
            ],

            'type' => [
                'nullable',
                'string',
                'in:text,image,video,audio,attachment',
            ],

            'body' => [
                'nullable',
                'string',
            ],

            'media_url' => [
                'nullable',
                'string',
                'max:2000',
            ],

            /*
             * اطلاعات عمومی Media
             */
            'metadata' => [
                'nullable',
                'array',
            ],

            'metadata.filename' => [
                'nullable',
                'string',
                'max:255',
            ],

            'metadata.mime_type' => [
                'nullable',
                'string',
                'max:150',
            ],

            'metadata.size' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'metadata.extension' => [
                'nullable',
                'string',
                'max:20',
            ],

            'metadata.width' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'metadata.height' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'metadata.duration' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'sent_at' => [
                'nullable',
                'date',
            ],
        ]);

        /*
         * Webhook فقط Queue را dispatch می‌کند.
         */
        ProcessInstagramWebhookJob::dispatch(
            $payload
        );

        return response()->json([
            'status' => true,
            'message' => 'Webhook accepted.',
        ], 202);
    }
}
