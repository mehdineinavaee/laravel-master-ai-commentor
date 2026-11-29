<?php

namespace App\Http\Controllers\Instagram;

use App\Http\Controllers\Controller;
use App\Jobs\GenerateAIResponseJob;
use App\Jobs\SendInstagramMessageJob;
use App\Models\Conversation;
use App\Services\Instagram\MessageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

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

        $messages->getCollection()->transform(
            function ($message) {
                $message->setAttribute(
                    'ai_generated',
                    (bool) data_get(
                        $message->metadata,
                        'ai_generated',
                        false
                    )
                );

                return $message;
            }
        );

        return response()->json([
            'status' => true,
            'data' => $messages,
        ]);
    }

    public function store(
        Request $request,
        Conversation $conversation
    ): JsonResponse {
        $this->authorizeConversation(
            $request,
            $conversation
        );

        $validated = $request->validate([
            'type' => [
                'nullable',
                'string',
                Rule::in([
                    'text',
                    'image',
                    'video',
                    'audio',
                    'attachment',
                ]),
            ],

            'message' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'media' => [
                'nullable',
                'file',
                'max:51200',
            ],
        ]);

        $type = $validated['type'] ?? 'text';

        if ($type === 'text') {
            $request->validate([
                'message' => [
                    'required',
                    'string',
                    'max:5000',
                ],
                'media' => [
                    'prohibited',
                ],
            ]);
        }

        if ($type === 'image') {
            $request->validate([
                'media' => [
                    'required',
                    'file',
                    'mimes:jpg,jpeg,png,gif,webp',
                    'max:10240',
                ],
            ]);
        }

        if ($type === 'video') {
            $request->validate([
                'media' => [
                    'required',
                    'file',
                    'mimes:mp4,mov,webm',
                    'max:51200',
                ],
            ]);
        }

        if ($type === 'audio') {
            $request->validate([
                'media' => [
                    'required',
                    'file',
                    'mimes:mp3,wav,m4a,aac,ogg',
                    'max:51200',
                ],
            ]);
        }

        if ($type === 'attachment') {
            $request->validate([
                'media' => [
                    'required',
                    'file',
                    'max:51200',
                ],
            ]);
        }

        $this->subscriptionService->consumeIfAllowed(
            $request->user(),
            'messages'
        );

        $account = $conversation->instagramAccount;

        $mediaUrl = null;
        $metadata = [];

        if ($request->hasFile('media')) {
            $file = $request->file('media');

            $path = $file->store(
                'instagram/messages',
                'public'
            );

            $mediaUrl = Storage::disk('public')->url($path);

            $metadata = [
                'filename' =>
                $file->getClientOriginalName(),

                'mime_type' =>
                $file->getMimeType(),

                'size' =>
                $file->getSize(),

                'extension' =>
                $file->getClientOriginalExtension(),
            ];
        }

        $message = $this->messageService->createOutgoing(
            $account,
            $conversation,
            [
                'external_id' => null,

                'sender_external_id' =>
                $account->external_id,

                'recipient_external_id' =>
                $conversation->participant_external_id,

                'type' =>
                $type,

                'body' =>
                $validated['message'] ?? null,

                'media_url' =>
                $mediaUrl,

                'metadata' =>
                $metadata,

                'status' =>
                'queued',

                'sent_at' =>
                null,
            ]
        );

        $message->setAttribute(
            'ai_generated',
            false
        );

        SendInstagramMessageJob::dispatch(
            $message->id
        );

        /*
         * اگر پیام دستی متنی باشد،
         * در صورت فعال بودن Auto Reply،
         * AI نیز برای آن پاسخ تولید می‌کند.
         *
         * پیام‌های media وارد این flow نمی‌شوند.
         */
        if (
            $type === 'text' &&
            filled($message->body)
        ) {
            GenerateAIResponseJob::dispatch(
                $message->id
            );
        }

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
                ->where(
                    'users.id',
                    $request->user()->id
                )
                ->exists(),
            403
        );
    }
}
