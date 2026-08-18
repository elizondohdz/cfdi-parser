<?php

namespace Tests\Unit\Support;

use App\Support\Money;
use InvalidArgumentException;
use Tests\TestCase;

class MoneyTest extends TestCase
{
    public function test_it_adds_values(): void
    {
        $result = Money::of('2296.26')
            ->add(Money::of('5567.40'));

        $this->assertSame(
            '7863.66',
            $result->toString()
        );
    }

    public function test_it_multiplies_values(): void
    {
        $result = Money::of('2296.26')
            ->multiply('0.16');

        $this->assertSame(
            '367.40',
            $result->round()->toString()
        );
    }

    public function test_it_rounds_values(): void
    {
        $result = Money::of('367.4016')->round();

        $this->assertSame(
            '367.40',
            $result->toString()
        );
    }

    public function test_it_rounds_up(): void
    {
        $result = Money::of('26.048')->round();

        $this->assertSame(
            '26.05',
            $result->toString()
        );
    }

    public function test_it_rejects_invalid_values(): void
    {
        $this->expectException(
            InvalidArgumentException::class
        );

        Money::of('invalid');
    }
}