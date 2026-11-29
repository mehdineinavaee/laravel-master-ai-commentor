<?php

namespace App\Services\AI\Providers;

use App\Services\AI\Contracts\AIProvider;

class FakeAIProvider implements AIProvider
{
    public function generate(
        string $message,
        array $settings = [],
        array $personality = []
    ): string {
        $tone = $personality['tone'] ?? 'friendly';

        $knowledge = $personality['knowledge'] ?? [];
        $conversationContext =
            $personality['conversation_context'] ?? [];

        $knowledgeText = '';

        if (!empty($knowledge)) {
            $knowledgeText = collect($knowledge)
                ->pluck('content')
                ->filter()
                ->implode("\n");
        }

        $previousMessages = collect($conversationContext)
            ->filter(
                fn(array $item) =>
                $item['message'] !== $message
            )
            ->values();

        /*
         * اگر Context قبلی وجود داشته باشد،
         * Fake Provider آن را در پاسخ نشان می‌دهد.
         */
        if ($previousMessages->isNotEmpty()) {
            $lastMessage = $previousMessages->last();

            $contextText = $lastMessage['message'] ?? '';

            if ($knowledgeText !== '') {
                return match ($tone) {
                    'formal' =>
                    "با توجه به گفت‌وگوی قبلی و اطلاعات ثبت‌شده:\n{$knowledgeText}",

                    'professional' =>
                    "با توجه به سابقه گفتگو و اطلاعات کسب‌وکار:\n{$knowledgeText}",

                    'short' =>
                    $knowledgeText,

                    default =>
                    "حتماً 😊\nبا توجه به گفت‌وگوی قبلی:\n"
                        . "{$contextText}\n\n"
                        . "بر اساس اطلاعات ثبت‌شده:\n"
                        . $knowledgeText,
                };
            }
        }

        if ($knowledgeText !== '') {
            return match ($tone) {
                'formal' =>
                "بر اساس اطلاعات ثبت‌شده:\n{$knowledgeText}",

                'professional' =>
                "بر اساس اطلاعات کسب‌وکار:\n{$knowledgeText}",

                'short' =>
                $knowledgeText,

                default =>
                "حتماً 😊\nبر اساس اطلاعات ثبت‌شده:\n{$knowledgeText}",
            };
        }

        return match ($tone) {
            'formal' =>
            "پیام شما دریافت شد. در حال حاضر این پاسخ توسط محیط آزمایشی هوش مصنوعی تولید شده است.",

            'professional' =>
            "پیام شما با موفقیت دریافت شد. این پاسخ توسط Provider آزمایشی تولید شده است.",

            'short' =>
            "پیام شما دریافت شد. این یک پاسخ آزمایشی است.",

            default =>
            "حتماً! پیام شما دریافت شد 😊\nاین یک پاسخ آزمایشی از هوش مصنوعی است.",
        };
    }
}
