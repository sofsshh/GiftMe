<?php

namespace App\Controller;

use App\Domain\Money;
use App\Service\QuoteCalculator;

final class QuoteController
{
    public function __construct(
        private QuoteCalculator $calculator
    ) {
    }

    public function calculate(
        int $amount,
        int $quantity,
        int $discount = 0
    ): array {
        $price = new Money($amount);

        $quote = $this->calculator->calculate(
            $price,
            $quantity,
            $discount
        );

        return [
            'quantity' => $quote->quantity,
            'price' => $quote->price->amount,
            'subtotal' => $quote->subtotal->amount,
            'discount' => $quote->discount,
            'discount_amount' => $quote->discountAmount->amount,
            'total' => $quote->total->amount,
            'currency' => $quote->total->currency,
        ];
    }
}