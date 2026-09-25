<?php

namespace App\Http\Controllers\Instagram;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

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
                'instagramAccount:id,username,display_name',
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
}
