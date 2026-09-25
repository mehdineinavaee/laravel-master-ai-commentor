<?php

namespace App\Exceptions;

use Exception;

class SubscriptionLimitException extends Exception
{
    public function __construct(
        string $message,
        public readonly string $type,
        public readonly int $used,
        public readonly ?int $limit,
        public readonly ?int $remaining
    ) {
        parent::__construct($message);
    }
}
