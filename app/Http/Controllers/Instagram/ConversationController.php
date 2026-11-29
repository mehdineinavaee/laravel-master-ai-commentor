<?php

namespace App\Http\Controllers\Instagram;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Events\ConversationRead;
use App\Models\InstagramAccount;
use App\Services\Instagram\MessageService;

class ConversationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $conversations = Conversation::query()
            ->whereHas('instagramAccount.users', function ($query) use ($user) {
                $query->where('users.id', $user->id);
            })
            ->with([
                'instagramAccount:id,external_id,username,display_name',
                'latestMessage' => function ($query) {
                    $query->select([
                        'messages.id',
                        'messages.conversation_id',
                        'messages.direction',
                        'messages.type',
                        'messages.body',
                        'messages.status',
                        'messages.sent_at',
                    ]);
                },
            ])
            ->latest('last_message_at')
            ->paginate(20);

        return response()->json([
            'status' => true,
            'data' => $conversations,
        ]);
    }

    public function stats(Request $request): JsonResponse
    {
        $user = $request->user();

        $accountIds = InstagramAccount::query()
            ->whereHas('users', function ($query) use ($user) {
                $query->where('users.id', $user->id);
            })
            ->pluck('id');

        $conversationQuery = Conversation::query()
            ->whereIn('instagram_account_id', $accountIds);

        $messageQuery = \App\Models\Message::query()
            ->whereIn('instagram_account_id', $accountIds);

        return response()->json([
            'status' => true,
            'data' => [
                'total_messages' => (clone $messageQuery)->count(),

                'today_messages' => (clone $messageQuery)
                    ->whereDate('created_at', today())
                    ->count(),

                'active_conversations' => (clone $conversationQuery)
                    ->whereNotNull('last_message_at')
                    ->count(),

                'pending_replies' => (clone $conversationQuery)
                    ->where('unread_count', '>', 0)
                    ->count(),
            ],
        ]);
    }

    public function show(
        Request $request,
        Conversation $conversation
    ): JsonResponse {
        $this->authorizeConversation(
            $request,
            $conversation
        );

        $conversation->load([
            'instagramAccount:id,username,display_name',
            'latestMessage',
        ]);

        return response()->json([
            'status' => true,
            'data' => [
                'conversation' => $conversation,
            ],
        ]);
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

    public function markAsRead(
        Conversation $conversation,
        MessageService $messageService
    ) {
        $account = InstagramAccount::query()
            ->where('id', $conversation->instagram_account_id)
            ->whereHas('users', function ($query) {
                $query->where('users.id', auth()->id());
            })
            ->firstOrFail();

        $messageService->markConversationAsRead(
            $account,
            $conversation
        );

        ConversationRead::dispatch(
            $conversation->refresh()
        );

        return response()->json([
            'status' => true,
            'message' => 'Conversation marked as read.',
            'data' => [
                'conversation' => [
                    'id' => $conversation->id,
                    'unread_count' => $conversation->unread_count,
                ],
            ],
        ]);
    }
}
