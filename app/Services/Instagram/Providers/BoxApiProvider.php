<?php

namespace App\Services\Instagram\Providers;

use App\Models\InstagramAccount;
use App\Services\Instagram\Contracts\InstagramProvider;
use RuntimeException;

class BoxApiProvider implements InstagramProvider
{
    public function getAuthorizationUrl(array $options = []): string
    {
        throw new RuntimeException(
            'BoxAPI provider is not configured yet.'
        );
    }

    public function exchangeCode(string $code, array $options = []): array
    {
        throw new RuntimeException(
            'BoxAPI provider is not configured yet.'
        );
    }

    public function getAccount(
        string $accessToken,
        array $options = []
    ): array {
        throw new RuntimeException(
            'BoxAPI provider is not configured yet.'
        );
    }

    public function disconnect(InstagramAccount $account): bool
    {
        throw new RuntimeException(
            'BoxAPI provider is not configured yet.'
        );
    }

    public function refreshToken(InstagramAccount $account): array
    {
        throw new RuntimeException(
            'BoxAPI provider is not configured yet.'
        );
    }

    public function sendMessage(
        InstagramAccount $account,
        string $recipientId,
        string $message,
        array $options = []
    ): array {
        throw new RuntimeException(
            'BoxAPI provider is not configured yet.'
        );
    }

    public function sendCommentReply(
        InstagramAccount $account,
        string $commentId,
        string $message
    ): array {
        throw new RuntimeException(
            'BoxAPI provider is not configured yet.'
        );
    }
}
