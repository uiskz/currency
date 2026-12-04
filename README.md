# uiskz/currency

Shared contracts for currency conversion.

The package defines `Uiskz\Currency\ConverterInterface`, a common interface for services that convert amounts between currencies using exchange rates for a given date. Applications type-hint against the interface and supply their own implementation (for example, one backed by a national bank rates feed or a local rates table).

## Requirements

- PHP 8.3 or newer
- `ext-mbstring`

## Installation

```bash
composer require uiskz/currency
```

## The interface

```php
namespace Uiskz\Currency;

interface ConverterInterface
{
    public function getDefaultCurrency(): string;

    public function convertCurrency(string $fromCurrency, string $toCurrency, float $amount, \DateTimeInterface $date): float;

    public function getCurrencyToCurrencyRate(string $fromCurrency, string $toCurrency, \DateTimeInterface $date): float;

    public function getCurrencyRate(string $currencyCode, \DateTimeInterface $date): array;
}
```

| Method | Purpose |
| --- | --- |
| `getDefaultCurrency()` | Code of the base currency the implementation works in. |
| `convertCurrency()` | Converts `$amount` from `$fromCurrency` to `$toCurrency` at the rate on `$date`. |
| `getCurrencyToCurrencyRate()` | Exchange rate between two currencies on `$date`. |
| `getCurrencyRate()` | Rate data for a single currency on `$date`. The shape of the returned array is defined by the implementation. |

## Usage

Implement the interface:

```php
use Uiskz\Currency\ConverterInterface;

final class MyConverter implements ConverterInterface
{
    public function getDefaultCurrency(): string
    {
        return 'KZT';
    }

    public function convertCurrency(string $fromCurrency, string $toCurrency, float $amount, \DateTimeInterface $date): float
    {
        return $amount * $this->getCurrencyToCurrencyRate($fromCurrency, $toCurrency, $date);
    }

    // getCurrencyToCurrencyRate() and getCurrencyRate() ...
}
```

Depend on the interface in your code:

```php
function priceInUsd(ConverterInterface $converter, float $priceKzt): float
{
    return $converter->convertCurrency('KZT', 'USD', $priceKzt, new \DateTimeImmutable());
}
```

## License

MIT
