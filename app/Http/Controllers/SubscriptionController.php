<?php

namespace App\Http\Controllers;

use App\Services\Subscription\SubscriptionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;

class SubscriptionController extends Controller
{
    public function __construct(
        protected SubscriptionService $subscriptionService
    ) {}

    public function show(Request $request): JsonResponse
    {
        $user = $request->user();

        try {
            $subscription = $user->activeSubscription()
                ->with('plan')
                ->first();

            if (!$subscription) {
                return response()->json([
                    'status' => false,
                    'message' => 'User does not have an active subscription.',
                ], 403);
            }

            $plan = $subscription->plan;

            $messages = $this->subscriptionService->checkLimit(
                $user,
                'messages'
            );

            $aiRequests = $this->subscriptionService->checkLimit(
                $user,
                'ai_requests'
            );

            $instagramAccounts = $this->subscriptionService->checkLimit(
                $user,
                'instagram_accounts'
            );

            return response()->json([
                'status' => true,

                'data' => [
                    'subscription' => [
                        'status' => $subscription->status,
                        'starts_at' => $subscription->starts_at,
                        'ends_at' => $subscription->ends_at,

                        'plan' => [
                            'name' => $plan->name,
                            'slug' => $plan->slug,
                            'description' => $plan->description,
                            'price' => $plan->price,
                            'currency' => $plan->currency,
                            'billing_period' => $plan->billing_period,
                            'limits' => $plan->limits,
                        ],
                    ],

                    'usage' => [
                        'messages' => $messages,
                        'ai_requests' => $aiRequests,
                        'instagram_accounts' => $instagramAccounts,
                    ],
                ],
            ]);
        } catch (RuntimeException $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 403);
        }
    }
}
