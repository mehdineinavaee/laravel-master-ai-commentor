<?php

namespace App\Http\Controllers\Instagram;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Services\Instagram\MessageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Jobs\SendInstagramMessageJob;

class MessageController extends Controller
{
    public function __construct(
        protected MessageService $messageService,
        protected \App\Services\Subscription\SubscriptionService $subscriptionService
    ) {}

    public function index(
        Request $request,
        Conversation $conversation
    ): JsonResponse {
        $this->authorizeConversation(
            $request,
            $conversation
        );

        $messages = $conversation
            ->messages()
            ->latest('created_at')
            ->paginate(30);

        return response()->json([
            'status' => true,
            'data' => $messages,
        ]);
    }

    public function store(
        Request $request,
        Conversation $conversation
    ): JsonResponse {
        $this->authorizeConversation($request, $conversation);

        $validated = $request->validate([
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $this->subscriptionService->consumeIfAllowed(
            $request->user(),
            'messages'
        );

        $account = $conversation->instagramAccount;

        /*
     * ابتدا پیام را در DB با وضعیت queued ذخیره می‌کنیم.
     */
        $message = $this->messageService->createOutgoing(
            $account,
            $conversation,
            [
                // external_id تا زمان پاسخ Provider باید null باشد.
                'external_id' => null,

                'sender_external_id' =>
                $account->external_id,

                'recipient_external_id' =>
                $conversation->participant_external_id,

                'type' => 'text',

                'body' =>
                $validated['message'],

                'status' => 'queued',

                'sent_at' => null,
            ]
        );

        /*
        * فقط ID پیام وارد Queue می‌شود.
        */
        SendInstagramMessageJob::dispatch($message->id);

        return response()->json([
            'status' => true,
            'data' => [
                'message' => $message,
            ],
        ], 202);
    }

    private function authorizeConversation(
        Request $request,
        Conversation $conversation
    ): void {
        abort_unless(
            $conversation->instagramAccount
                ->users()
                ->where('users.id', $request->user()->id)
                ->exists(),
            403
        );
    }
}
