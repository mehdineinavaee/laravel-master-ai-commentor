<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessInstagramWebhookJob;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InstagramWebhookController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $payload = $request->validate([
            'account_external_id' => ['required', 'string', 'max:150'],
            'conversation_external_id' => ['required', 'string', 'max:150'],
            'message_external_id' => ['required', 'string', 'max:150'],
            'sender_external_id' => ['required', 'string', 'max:150'],
            'recipient_external_id' => ['required', 'string', 'max:150'],
            'type' => ['nullable', 'string', 'max:50'],
            'body' => ['nullable', 'string'],
            'media_url' => ['nullable', 'string', 'max:2000'],
            'sent_at' => ['nullable', 'date'],
            'metadata' => ['nullable', 'array'],
        ]);

        ProcessInstagramWebhookJob::dispatch($payload);

        return response()->json([
            'status' => true,
            'message' => 'Webhook accepted.',
        ], 202);
    }
}
