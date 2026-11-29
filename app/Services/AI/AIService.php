<?php

namespace App\Services\AI;

use App\Models\AIKnowledgeSource;
use App\Models\AIPersonality;
use App\Models\AISetting;
use App\Models\Conversation;
use App\Models\User;
use App\Services\AI\Contracts\AIProvider;
use App\Services\Subscription\SubscriptionService;
use RuntimeException;

class AIService
{
    public function __construct(
        protected AIProvider $provider,
        protected SubscriptionService $subscriptionService
    ) {}

    public function getSettings(User $user): AISetting
    {
        return AISetting::firstOrCreate(
            ['user_id' => $user->id],
            [
                'model' => 'gpt',
                'creativity' => 60,
                'enabled' => true,
            ]
        );
    }

    public function updateSettings(
        User $user,
        array $data
    ): AISetting {
        $settings = $this->getSettings($user);

        $settings->update($data);

        return $settings->fresh();
    }

    public function getPersonality(User $user): AIPersonality
    {
        return AIPersonality::firstOrCreate(
            ['user_id' => $user->id],
            [
                'tone' => 'friendly',
                'instructions' => null,
                'tags' => [],
            ]
        );
    }

    public function updatePersonality(
        User $user,
        array $data
    ): AIPersonality {
        $personality = $this->getPersonality($user);

        $personality->update($data);

        return $personality->fresh();
    }

    public function getKnowledge(User $user)
    {
        return AIKnowledgeSource::query()
            ->where('user_id', $user->id)
            ->latest()
            ->get();
    }

    public function addKnowledge(
        User $user,
        array $data
    ): AIKnowledgeSource {
        return AIKnowledgeSource::create([
            'user_id' => $user->id,
            'title' => $data['title'],
            'type' => $data['type'] ?? 'Text',
            'size' => $data['size'] ?? null,
            'path' => $data['path'] ?? null,
            'content' => $data['content'] ?? null,
            'status' => 'ready',
            'metadata' => $data['metadata'] ?? null,
        ]);
    }

    public function deleteKnowledge(
        User $user,
        AIKnowledgeSource $source
    ): void {
        if ($source->user_id !== $user->id) {
            throw new RuntimeException(
                'Knowledge source does not belong to this user.'
            );
        }

        $source->delete();
    }

    public function test(
        User $user,
        string $message
    ): string {
        return $this->generate(
            $user,
            $message,
            'ai_test'
        );
    }

    public function generateResponse(
        User $user,
        string $message,
        Conversation $conversation
    ): string {
        return $this->generate(
            $user,
            $message,
            'conversation',
            $conversation
        );
    }

    public function generateCommentResponse(
        User $user,
        string $message
    ): string {
        return $this->generate(
            $user,
            $message,
            'comment'
        );
    }

    protected function generate(
        User $user,
        string $message,
        string $source,
        ?Conversation $conversation = null
    ): string {
        $settings = $this->getSettings($user);
        $personality = $this->getPersonality($user);

        if (!$settings->enabled) {
            throw new RuntimeException(
                'AI service is disabled.'
            );
        }

        $limit = $this->subscriptionService->checkLimit(
            $user,
            'ai_requests'
        );

        if (!$limit['allowed']) {
            throw new RuntimeException(
                'AI request limit has been reached.'
            );
        }

        $knowledge = $this->findRelevantKnowledge(
            $user,
            $message
        );

        $context = $conversation
            ? $this->getConversationContext($conversation, $message)
            : [];

        $personalityData = array_merge(
            $personality->toArray(),
            [
                'knowledge' => $knowledge,
                'conversation_context' => $context,
            ]
        );

        $response = $this->provider->generate(
            $message,
            $settings->toArray(),
            $personalityData
        );

        $this->subscriptionService->consume(
            $user,
            'ai_requests',
            1,
            [
                'source' => $source,
                'model' => $settings->model,
            ]
        );

        return $response;
    }

    protected function getConversationContext(
        Conversation $conversation,
        string $currentMessage
    ): array {
        return $conversation
            ->messages()
            ->where('type', 'text')
            ->whereNotNull('body')
            ->latest('id')
            ->limit(10)
            ->get([
                'id',
                'direction',
                'body',
                'sent_at',
            ])
            ->reverse()
            ->values()
            ->map(function ($message) {
                return [
                    'id' => $message->id,
                    'role' => $message->direction === 'incoming'
                        ? 'user'
                        : 'assistant',
                    'message' => $message->body,
                    'sent_at' => $message->sent_at?->toISOString(),
                ];
            })
            ->all();
    }

    protected function findRelevantKnowledge(
        User $user,
        string $message
    ): array {
        $sources = AIKnowledgeSource::query()
            ->where('user_id', $user->id)
            ->where('status', 'ready')
            ->whereNotNull('content')
            ->where('content', '!=', '')
            ->get([
                'id',
                'title',
                'type',
                'content',
            ]);

        if ($sources->isEmpty()) {
            return [];
        }

        $messageWords = $this->extractKeywords($message);

        if (empty($messageWords)) {
            return $this->formatKnowledge(
                $sources->take(3)
            );
        }

        $scored = $sources->map(function (
            AIKnowledgeSource $source
        ) use ($messageWords) {
            $text = $this->normalizeText(
                $source->title . ' ' . $source->content
            );

            $score = 0;

            foreach ($messageWords as $word) {
                if (str_contains($text, $word)) {
                    $score++;
                }
            }

            return [
                'source' => $source,
                'score' => $score,
            ];
        });

        $relevant = $scored
            ->filter(fn(array $item) => $item['score'] > 0)
            ->sortByDesc('score')
            ->take(3)
            ->pluck('source');

        return $this->formatKnowledge($relevant);
    }

    protected function extractKeywords(string $message): array
    {
        $message = $this->normalizeText($message);

        $words = preg_split(
            '/\s+/u',
            $message,
            -1,
            PREG_SPLIT_NO_EMPTY
        );

        $stopWords = [
            'از',
            'به',
            'با',
            'در',
            'را',
            'که',
            'و',
            'یا',
            'برای',
            'چیست',
            'چقدر',
            'چند',
            'است',
            'هست',
            'دارید',
            'دارد',
            'می‌شود',
            'میشه',
            'میشود',
            'من',
            'ما',
            'شما',
            'این',
            'آن',
            'the',
            'is',
            'are',
            'what',
            'how',
            'much',
            'a',
            'an',
            'and',
            'or',
            'for',
        ];

        return array_values(array_unique(
            array_filter(
                $words,
                fn(string $word) =>
                mb_strlen($word) >= 2 &&
                    !in_array($word, $stopWords, true)
            )
        ));
    }

    protected function normalizeText(string $text): string
    {
        $text = mb_strtolower($text);

        return str_replace(
            [
                'ي',
                'ى',
                'ك',
                'ۀ',
                'ة',
                '‌',
            ],
            [
                'ی',
                'ی',
                'ک',
                'ه',
                'ه',
                '',
            ],
            $text
        );
    }

    protected function formatKnowledge($sources): array
    {
        return collect($sources)
            ->map(function (AIKnowledgeSource $source) {
                return [
                    'id' => $source->id,
                    'title' => $source->title,
                    'type' => $source->type,
                    'content' => $source->content,
                ];
            })
            ->values()
            ->all();
    }
}
