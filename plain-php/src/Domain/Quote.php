<?php

namespace App\Domain;

final readonly class Quote
{
    public function __construct(
        public int $quantity,
        public Money $price,
        public int $discount,
        public Money $subtotal,
        public Money $discountAmount,
        public Money $total
    ) {
    }
}