<?php

namespace App\Services\Instagram\Providers;

use App\Models\InstagramAccount;
use App\Services\Instagram\Contracts\InstagramProvider;
use Illuminate\Support\Str;

class FakeInstagramProvider implements InstagramProvider
{
    public function getAuthorizationUrl(array $options = []): string
    {
        $query = [
            'code' => 'fake_' . Str::random(20),
        ];

        if (!empty($options['username'])) {
            $query['username'] = $options['username'];
        }

        if (!empty($options['description'])) {
            $query['description'] = $options['description'];
        }

        return url('/api/v1/instagram/accounts/callback')
            . '?' . http_build_query($query);
    }

    public function exchangeCode(
        string $code,
        array $options = []
    ): array {
        return [
            'access_token' =>
            'fake_access_token_' .
                Str::random(40),

            'token_expires_at' =>
            now()->addDays(60),
        ];
    }

    public function getAccount(
        string $accessToken,
        array $options = []
    ): array {
        $username = trim(
            ltrim(
                $options['username'] ?? 'demo_instagram',
                '@'
            )
        );

        $description = trim(
            $options['description'] ?? ''
        );

        return [
            'external_id' =>
            'fake_' . Str::random(12),

            'username' =>
            $username,

            'display_name' =>
            $description !== ''
                ? $description
                : $username,

            'profile_picture' => null,

            'description' =>
            $description !== ''
                ? $description
                : null,
        ];
    }

    public function disconnect(
        InstagramAccount $account
    ): bool {
        return true;
    }

    public function refreshToken(
        InstagramAccount $account
    ): array {
        return [
            'access_token' =>
            'fake_access_token_' .
                Str::random(40),

            'token_expires_at' =>
            now()->addDays(60),
        ];
    }

    public function sendMessage(
        InstagramAccount $account,
        string $recipientId,
        string $message,
        array $options = []
    ): array {
        $type = $options['type'] ?? 'text';

        $externalMessageId =
            'fake_message_' .
            Str::random(20);

        $media = null;

        if ($type !== 'text') {
            $media = [
                'url' =>
                $options['media_url'] ?? null,

                'filename' =>
                $options['filename'] ?? null,

                'mime_type' =>
                $options['mime_type'] ?? null,

                'size' =>
                isset($options['size'])
                    ? (int) $options['size']
                    : null,

                'width' =>
                isset($options['width'])
                    ? (int) $options['width']
                    : null,

                'height' =>
                isset($options['height'])
                    ? (int) $options['height']
                    : null,

                'duration' =>
                isset($options['duration'])
                    ? (float) $options['duration']
                    : null,
            ];
        }

        return [
            'success' => true,

            'external_message_id' =>
            $externalMessageId,

            'recipient_id' =>
            $recipientId,

            'type' =>
            $type,

            'message' =>
            $message,

            'media' =>
            $media,

            'sent_at' =>
            now()->toISOString(),
        ];
    }

    public function sendCommentReply(
        InstagramAccount $account,
        string $commentId,
        string $message
    ): array {
        return [
            'success' => true,

            'external_comment_id' =>
            'fake_comment_reply_' .
                Str::random(20),

            'comment_id' =>
            $commentId,

            'message' =>
            $message,

            'sent_at' =>
            now()->toISOString(),
        ];
    }
}
