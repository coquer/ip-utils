# IP Utils

Small PHP library for IPv4 and IPv6 addresses: validation, normalisation, and matching against literals, wildcard patterns and CIDR subnets.

Requires PHP 8.2+.

```sh
composer require jycr753/ip-utils
```

## Usage

```php
use IpUtils\Factory;

$ip = Factory::getAddress('2001:db8::1');   // IPv4 or IPv6
$ip->getExpanded();                         // 2001:0db8:0000:...:0001
$ip->getCompact();                          // 2001:db8::1

$ip->matches(Factory::getExpression('2001:db8::/32'));    // subnet
$ip->matches(Factory::getExpression('2001:db8::1'));      // literal

Factory::getAddress('10.1.2.3')->matches(Factory::getExpression('10.*.*.3'));  // pattern

Factory::getAddress('192.168.1.1')->isPrivate();   // also isLoopback(), isMulticast(), isLinkLocal() (IPv4)
```

Notes:

- `*` in a pattern matches one or more digits within a single block. IPv6 patterns must list all 8 blocks (no `::`).
- Matching an IPv4 address against an IPv6 subnet (or the other way round) throws `LogicException`. With a pattern it throws `UnexpectedValueException`.
- Invalid expressions throw `IpUtils\Exception\InvalidExpressionException`.

## Development

```sh
composer install
composer test   # PHPUnit
composer lint   # PHPCS (PSR-12)
```
