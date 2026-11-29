<?php

namespace App\Services\AI\Contracts;

interface AIProvider
{
    public function generate(string $message, array $settings = [], array $personality = []): string;
}
