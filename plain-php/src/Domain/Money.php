<?php

namespace App\Domain;

final readonly class Money
{
    public function __construct(
        public int $amount,
        public string $currency = 'RUB'
    ) {
        if ($amount < 0) {
            throw new \InvalidArgumentException(
                'Amount cannot be negative.'
            );
        }

        if (!preg_match('/^[A-Z]{3}$/', $currency)) {
            throw new \InvalidArgumentException(
                'Currency must be a valid three-letter code.'
            );
        }
    }
}