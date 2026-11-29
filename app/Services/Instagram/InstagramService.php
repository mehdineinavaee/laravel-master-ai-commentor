<?php

namespace App\Services\Instagram;

use App\Models\InstagramAccount;
use App\Models\User;
use App\Services\Instagram\Contracts\InstagramProvider;
use App\Services\Subscription\SubscriptionService;
use Illuminate\Support\Facades\DB;

class InstagramService
{
    public function __construct(
        protected InstagramProvider $provider,
        protected SubscriptionService $subscriptionService
    ) {}

    public function getAuthorizationUrl(array $options = []): string
    {
        return $this->provider->getAuthorizationUrl($options);
    }

    public function connect(
        User $user,
        string $code,
        array $options = []
    ): InstagramAccount {
        return DB::transaction(function () use (
            $user,
            $code,
            $options
        ) {
            $limit = $this->subscriptionService
                ->checkInstagramAccountLimit($user);

            if (!$limit['allowed']) {
                throw new \App\Exceptions\SubscriptionLimitException(
                    'Instagram account limit exceeded.',
                    'instagram_accounts',
                    $limit['used'],
                    $limit['limit'],
                    $limit['remaining']
                );
            }

            $tokenData = $this->provider->exchangeCode(
                $code,
                $options
            );

            $accountData = $this->provider->getAccount(
                $tokenData['access_token'],
                $options
            );

            $account = InstagramAccount::create([
                'owner_user_id' => $user->id,
                'provider' => config('instagram.provider'),

                'external_id' =>
                $accountData['external_id'] ?? null,

                'username' =>
                $accountData['username'] ?? null,

                'display_name' =>
                $accountData['display_name'] ?? null,

                'profile_picture' =>
                $accountData['profile_picture'] ?? null,

                'status' => 'connected',

                'auto_reply' => false,

                'access_token' =>
                $tokenData['access_token'],

                'token_expires_at' =>
                $tokenData['token_expires_at'] ?? null,

                'provider_data' =>
                $accountData,

                'connected_at' => now(),
            ]);

            $account->users()->attach($user->id, [
                'role' => 'owner',
            ]);

            return $account;
        });
    }

    public function disconnect(
        InstagramAccount $account
    ): bool {
        $result = $this->provider->disconnect($account);

        if ($result) {
            $account->update([
                'status' => 'disconnected',
            ]);
        }

        return $result;
    }

    public function refreshToken(
        InstagramAccount $account
    ): InstagramAccount {
        $tokenData = $this->provider->refreshToken($account);

        $account->update([
            'access_token' => $tokenData['access_token'],
            'token_expires_at' => $tokenData['token_expires_at'] ?? null,
            'status' => 'connected',
        ]);

        return $account->refresh();
    }

    public function sendMessage(
        InstagramAccount $account,
        string $recipientId,
        string $message,
        array $options = []
    ): array {
        return $this->provider->sendMessage(
            $account,
            $recipientId,
            $message,
            $options
        );
    }

    public function sendCommentReply(
        InstagramAccount $account,
        string $commentId,
        string $message
    ): array {
        return $this->provider->sendCommentReply(
            $account,
            $commentId,
            $message
        );
    }
}
