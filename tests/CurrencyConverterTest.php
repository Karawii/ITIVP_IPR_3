<?php

namespace Tests;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use App\CurrencyConverter;

class CurrencyConverterTest extends TestCase
{
    private CurrencyConverter $converter;

    protected function setUp(): void
    {
        $this->converter = new CurrencyConverter();
    }

    public function testUsdToEur()
    {
        $result = $this->converter->convert(100, 'USD', 'EUR');
        $this->assertEquals(90, $result);
    }

    public function testEurToUsd()
    {
        $converter = new CurrencyConverter();
        $result = $converter->convert(100, 'EUR', 'USD');
        $this->assertEqualsWithDelta(110, $result, 0.00001);
    }

    public function testRubToEur()
    {
        $result = $this->converter->convert(1000, 'RUB', 'EUR');
        $this->assertEquals(10, $result);
    }

    public function testZeroAmount()
    {
        $result = $this->converter->convert(0, 'USD', 'EUR');
        $this->assertEquals(0, $result);
    }

     public function testNegativeAmountThrowsException()
    {
        $converter = new CurrencyConverter();
        $this->expectException(InvalidArgumentException::class);
        $converter->convert(-10, 'USD', 'EUR');
    }

    public function testUnknownSourceCurrency()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->converter->convert(100, 'ABC', 'USD');
    }

    public function testUnsupportedConversionDirection()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->converter->convert(100, 'USD', 'JPY');
    }
}
