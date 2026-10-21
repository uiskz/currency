<?php
declare(strict_types=1);

namespace Uiskz\Currency;

interface ConverterInterface
{
    public function getDefaultCurrency(): string;

    public function convertCurrency(string $fromCurrency, string $toCurrency, float $amount, \DateTimeInterface $date): float;

    public function getCurrencyToCurrencyRate(string $fromCurrency, string $toCurrency, \DateTimeInterface $date): float;

    public function getCurrencyRate(string $currencyCode, \DateTimeInterface $date): array;

}