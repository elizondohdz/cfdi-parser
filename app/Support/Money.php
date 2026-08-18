<?php

namespace App\Support;

use InvalidArgumentException;

final readonly class Money
{
    private function __construct(
        private string $amount,
    ) {}

    public static function of(string|int $amount): self
    {
        if (!is_numeric($amount)) {
            throw new InvalidArgumentException(
                'Invalid monetary value.'
            );
        }

        return new self(
            self::normalize($amount)
        );
    }

    public function add(self $other): self
    {
        return new self(
            bcadd($this->amount, $other->amount, 6)
        );
    }

    public function subtract(self $other): self
    {
        return new self(
            bcsub($this->amount, $other->amount, 6)
        );
    }

    public function multiply(string|int $value): self
    {
        return new self(
            bcmul($this->amount, (string) $value, 6)
        );
    }

    public function round(int $scale = 2): self
    {
        $value = $this->amount;

        $negative = str_starts_with($value, '-');

        if ($negative) {
            $value = substr($value, 1);
        }

        [$integer, $decimal] = array_pad(
            explode('.', $value, 2),
            2,
            ''
        );

        $decimal = str_pad(
            $decimal,
            $scale + 1,
            '0'
        );

        $roundDigit = (int) $decimal[$scale];

        $decimal = substr($decimal, 0, $scale);

        $result = $integer;

        if ($scale > 0) {
            $result .= '.' . $decimal;
        }

        if ($roundDigit >= 5) {
            $increment = bcdiv(
                '1',
                bcpow('10', (string) $scale, 6),
                $scale
            );

            $result = bcadd(
                $result,
                $increment,
                $scale
            );
        }

        if ($negative) {
            $result = '-' . $result;
        }

        return new self($result);
    }

    public function toString(int $scale = 2): string
    {
        return bcadd(
            $this->amount,
            '0',
            $scale
        );
    }

    private static function normalize(string|int $amount): string
    {
        $amount = trim((string) $amount);

        if (!preg_match('/^-?\d+(\.\d+)?$/', $amount)) {
            throw new InvalidArgumentException(
                'Invalid monetary value.'
            );
        }

        return $amount;
    }
}