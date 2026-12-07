<?php

declare(strict_types=1);

namespace App\Service;

use App\Domain\Money;
use App\Domain\Quote;

final class QuoteCalculator
{
    public function calculate(
        Money $price,
        int $quantity,
        int $discount = 0
    ): Quote {
        if ($quantity <= 0) {
            throw new \InvalidArgumentException(
                'Quantity must be greater than zero.'
            );
        }

        if ($price->amount <= 0) {
            throw new \InvalidArgumentException(
                'Price must be greater than zero.'
            );
        }

        if ($discount < 0 || $discount > 50) {
            throw new \InvalidArgumentException(
                'Discount must be between 0 and 50.'
            );
        }

        $subtotalAmount = $price->amount * $quantity;

        $discountAmount = intdiv(
            $subtotalAmount * $discount + 50,
            100
        );

        $totalAmount = $subtotalAmount - $discountAmount;

        return new Quote(
            quantity: $quantity,
            price: $price,
            discount: $discount,
            subtotal: new Money($subtotalAmount, $price->currency),
            discountAmount: new Money($discountAmount, $price->currency),
            total: new Money($totalAmount, $price->currency)
        );
    }
}