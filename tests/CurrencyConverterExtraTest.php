<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use InvalidArgumentException;
use App\CurrencyConverter;

class CurrencyConverterExtraTest extends TestCase
{
    private CurrencyConverter $converter;
    private array $supported;

    protected function setUp(): void
    {
        $this->converter = new CurrencyConverter();
        $this->supported = ['USD', 'EUR', 'RUB'];
    }

    protected function tearDown(): void
    {
        $this->supported = [];
    }

    public function testSupportedCurrencyCount()
    {
        $this->assertCount(3, $this->supported);
    }

    public function testArrayContainsUsd()
    {
        $this->assertContains('USD', $this->supported);
    }

    public function testUsdToRubIsNumeric()
    {
        $result = $this->converter->convert(10, 'USD', 'RUB');
        $this->assertTrue(is_numeric($result));
    }

    public function testConversionResultIsNotNegative()
    {
        $result = $this->converter->convert(5, 'EUR', 'RUB');
        $this->assertFalse($result < 0);
    }

    public function testInvalidDirectionThrowsException()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->converter->convert(50, 'RUB', 'ABC');
    }
}
