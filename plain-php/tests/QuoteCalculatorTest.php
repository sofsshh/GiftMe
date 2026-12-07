<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use App\Domain\Money;
use App\Service\QuoteCalculator;

require_once __DIR__ . '/../vendor/autoload.php';

final class QuoteCalculatorTest extends TestCase
{
    private QuoteCalculator $calculator;

    protected function setUp(): void
    {
        $this->calculator = new QuoteCalculator();
    }

    public function testNormalCalculation(): void
    {
        $result = $this->calculator->calculate(
            new Money(1250),
            10,
            7
        );

        $this->assertSame(12500, $result->subtotal->amount);
        $this->assertSame(875, $result->discountAmount->amount);
        $this->assertSame(11625, $result->total->amount);
    }

    public function testZeroDiscount(): void
    {
        $result = $this->calculator->calculate(
            new Money(1000),
            2,
            0
        );

        $this->assertSame(2000, $result->subtotal->amount);
        $this->assertSame(0, $result->discountAmount->amount);
        $this->assertSame(2000, $result->total->amount);
    }

    public function testMaximumDiscount(): void
    {
        $result = $this->calculator->calculate(
            new Money(1000),
            2,
            50
        );

        $this->assertSame(2000, $result->subtotal->amount);
        $this->assertSame(1000, $result->discountAmount->amount);
        $this->assertSame(1000, $result->total->amount);
    }

    public function testZeroQuantityIsRejected(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->calculator->calculate(new Money(1000), 0, 10);
    }

    public function testNegativePriceIsRejected(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Money(-100);
    }

    public function testZeroPriceIsRejected(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->calculator->calculate(new Money(0), 2, 10);
    }

    public function testDiscountAboveFiftyIsRejected(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->calculator->calculate(new Money(1000), 2, 51);
    }

    public function testDiscountRounding(): void
    {
        $result = $this->calculator->calculate(
            new Money(3),
            1,
            50
        );

        $this->assertSame(2, $result->discountAmount->amount);
        $this->assertSame(1, $result->total->amount);
    }
}