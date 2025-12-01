<?php

namespace App;

class CurrencyConverter
{
    private array $rates = [
        'USD' => [
            'EUR' => 0.9,
            'RUB' => 90,
        ],
        'EUR' => [
            'USD' => 1.1,
            'RUB' => 100,
        ],
        'RUB' => [
            'USD' => 0.011,
            'EUR' => 0.01,
        ],
    ];

    public function convert(float $amount, string $fromCurrency, string $toCurrency): float
    {
        if ($amount < 0) {
            throw new \InvalidArgumentException("Amount must be non-negative");
        }

        if (!isset($this->rates[$fromCurrency])) {
            throw new \InvalidArgumentException("Unknown source currency: $fromCurrency");
        }

        if (!isset($this->rates[$fromCurrency][$toCurrency])) {
            throw new \InvalidArgumentException("Cannot convert from $fromCurrency to $toCurrency");
        }

        return $amount * $this->rates[$fromCurrency][$toCurrency];
    }
}
