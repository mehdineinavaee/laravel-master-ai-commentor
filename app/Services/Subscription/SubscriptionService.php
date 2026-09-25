<?php

namespace App\Services\Subscription;

use App\Models\User;
use App\Models\UsageRecord;
use Illuminate\Support\Carbon;
use RuntimeException;
use App\Exceptions\SubscriptionLimitException;

class SubscriptionService
{
    /**
     * Check whether the user can consume a specific resource.
     */
    public function checkLimit(
        User $user,
        string $type,
        int $amount = 1
    ): array {
        $subscription = $user->activeSubscription()
            ->with('plan')
            ->first();

        if (!$subscription) {
            throw new RuntimeException(
                'User does not have an active subscription.'
            );
        }

        $limitKey = $this->getLimitKey($type);

        $limit = data_get(
            $subscription->plan->limits,
            $limitKey
        );

        $used = $this->getUsage($user, $type);

        // Instagram accounts are resource-based,
        // not monthly usage-based.
        if ($type === 'instagram_accounts') {
            $used = $user->ownedInstagramAccounts()->count();

            if ($limit === null) {
                return [
                    'allowed' => true,
                    'used' => $used,
                    'limit' => null,
                    'remaining' => null,
                ];
            }

            return [
                'allowed' => ($used + $amount) <= $limit,
                'used' => $used,
                'limit' => $limit,
                'remaining' => max(0, $limit - $used),
            ];
        }

        // null means unlimited
        if ($limit === null) {
            return [
                'allowed' => true,
                'used' => $used,
                'limit' => null,
                'remaining' => null,
            ];
        }

        $remaining = max(0, $limit - $used);

        return [
            'allowed' => ($used + $amount) <= $limit,
            'used' => $used,
            'limit' => $limit,
            'remaining' => $remaining,
        ];
    }

    /**
     * Record resource usage.
     */
    public function consume(
        User $user,
        string $type,
        int $amount = 1,
        array $metadata = []
    ): UsageRecord {
        return UsageRecord::create([
            'user_id' => $user->id,
            'type' => $type,
            'amount' => $amount,
            'period' => $this->currentPeriod(),
            'metadata' => $metadata ?: null,
        ]);
    }

    /**
     * Get current usage for a resource type.
     */
    public function getUsage(
        User $user,
        string $type
    ): int {
        return (int) UsageRecord::query()
            ->where('user_id', $user->id)
            ->where('type', $type)
            ->whereDate('period', $this->currentPeriod())
            ->sum('amount');
    }

    /**
     * Get current usage period.
     */
    protected function currentPeriod(): Carbon
    {
        return now()->startOfMonth();
    }

    /**
     * Convert internal resource type to plan limit key.
     */
    protected function getLimitKey(string $type): string
    {
        return match ($type) {
            'messages' => 'messages_per_month',
            'ai_requests' => 'ai_requests_per_month',
            'instagram_accounts' => 'instagram_accounts',
            default => throw new RuntimeException(
                "Unknown subscription limit type: {$type}"
            ),
        };
    }

    public function consumeIfAllowed(
        User $user,
        string $type,
        int $amount = 1,
        array $metadata = []
    ): ?UsageRecord {
        $result = $this->checkLimit(
            $user,
            $type,
            $amount
        );

        if (!$result['allowed']) {
            throw new SubscriptionLimitException(
                "Subscription limit exceeded for {$type}.",
                $type,
                $result['used'],
                $result['limit'],
                $result['remaining']
            );
        }

        // Resource limits such as Instagram accounts
        // are calculated from the current database state.
        if ($type === 'instagram_accounts') {
            return null;
        }

        return $this->consume(
            $user,
            $type,
            $amount,
            $metadata
        );
    }

    public function checkInstagramAccountLimit(User $user): array
    {
        $subscription = $user->activeSubscription()
            ->with('plan')
            ->first();

        if (!$subscription) {
            throw new RuntimeException(
                'User does not have an active subscription.'
            );
        }

        $limit = data_get(
            $subscription->plan->limits,
            'instagram_accounts'
        );

        $used = $user->ownedInstagramAccounts()->count();

        if ($limit === null) {
            return [
                'allowed' => true,
                'used' => $used,
                'limit' => null,
                'remaining' => null,
            ];
        }

        return [
            'allowed' => $used < $limit,
            'used' => $used,
            'limit' => $limit,
            'remaining' => max(0, $limit - $used),
        ];
    }
}
