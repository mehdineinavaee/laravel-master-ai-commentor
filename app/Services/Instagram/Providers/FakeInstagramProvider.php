<?php

namespace App\Services\Instagram\Providers;

use App\Models\InstagramAccount;
use App\Services\Instagram\Contracts\InstagramProvider;
use Illuminate\Support\Str;

class FakeInstagramProvider implements InstagramProvider
{
    public function getAuthorizationUrl(array $options = []): string
    {
        return url('/api/v1/instagram/accounts/callback') .
            '?code=fake_' . Str::random(20);
    }

    public function exchangeCode(string $code, array $options = []): array
    {
        return [
            'access_token' => 'fake_access_token_' . Str::random(40),
            'token_expires_at' => now()->addDays(60),
        ];
    }

    public function getAccount(
        string $accessToken,
        array $options = []
    ): array {
        return [
            'external_id' => 'fake_' . Str::random(12),
            'username' => 'demo_instagram',
            'display_name' => 'Demo Instagram',
            'profile_picture' => null,
        ];
    }

    public function disconnect(InstagramAccount $account): bool
    {
        return true;
    }

    public function refreshToken(InstagramAccount $account): array
    {
        return [
            'access_token' => 'fake_access_token_' . Str::random(40),
            'token_expires_at' => now()->addDays(60),
        ];
    }

    public function sendMessage(
        InstagramAccount $account,
        string $recipientId,
        string $message,
        array $options = []
    ): array {
        return [
            'success' => true,
            'external_message_id' => 'fake_message_' . Str::random(20),
            'recipient_id' => $recipientId,
            'message' => $message,
        ];
    }
}
