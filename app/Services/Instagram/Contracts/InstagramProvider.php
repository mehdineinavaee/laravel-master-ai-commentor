<?php

namespace App\Services\Instagram\Contracts;

use App\Models\InstagramAccount;

interface InstagramProvider
{
    public function getAuthorizationUrl(array $options = []): string;

    public function exchangeCode(string $code, array $options = []): array;

    public function getAccount(string $accessToken, array $options = []): array;

    public function disconnect(InstagramAccount $account): bool;

    public function refreshToken(InstagramAccount $account): array;

    public function sendMessage(
        InstagramAccount $account,
        string $recipientId,
        string $message,
        array $options = []
    ): array;

    public function sendCommentReply(
        InstagramAccount $account,
        string $commentId,
        string $message
    ): array;
}
