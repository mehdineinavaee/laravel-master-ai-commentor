<?php

namespace App\Http\Controllers\AI;

use App\Http\Controllers\Controller;
use App\Services\AI\AIService;
use App\Services\Subscription\SubscriptionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AIController extends Controller
{
    public function __construct(
        protected AIService $aiService,
        protected SubscriptionService $subscriptionService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $settings = $this->aiService->getSettings($user);
        $knowledgeCount = $user->aiKnowledgeSources()->count();

        $usage = $this->subscriptionService->checkLimit(
            $user,
            'ai_requests'
        );

        return response()->json([
            'status' => true,
            'data' => [
                'requests' => $usage,
                'model' => $settings->model,
                'enabled' => $settings->enabled,
                'knowledge_count' => $knowledgeCount,
            ],
        ]);
    }
}
