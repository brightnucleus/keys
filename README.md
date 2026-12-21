# Bright Nucleus Keys

[![Latest Stable Version](https://img.shields.io/packagist/v/brightnucleus/keys.svg)](https://packagist.org/packages/brightnucleus/keys)
[![Total Downloads](https://img.shields.io/packagist/dt/brightnucleus/keys.svg)](https://packagist.org/packages/brightnucleus/keys)
[![Latest Unstable Version](https://img.shields.io/packagist/vpre/brightnucleus/keys.svg)](https://packagist.org/packages/brightnucleus/keys)
[![License](https://img.shields.io/packagist/l/brightnucleus/keys.svg)](https://packagist.org/packages/brightnucleus/keys)

This package provides validatable key objects that are meant to be used as identifiers.

## Table Of Contents

* [Installation](#installation)
* [Upgrading stored identifiers](#upgrading-stored-identifiers)
* [Basic Usage](#basic-usage)
* [Advanced Usage](#advanced-usage)
* [Contributing](#contributing)
* [License](#license)

## Installation

The best way to use this package is through Composer:

```BASH
composer require brightnucleus/keys
```

The proposed 0.2.0 release requires PHP 8.0 or later. Keep
`brightnucleus/keys:^0.1` on PHP 7.4 or until all readers can upgrade.

## Upgrading stored identifiers

The proposed 0.2.0 reads native PHP records written by 0.1.x (`C:`) and
writes the modern object format (`O:`) for `Key` and `UUID`. PHP 8.1
deprecated relying on `Serializable` alone. **v0.1.2 cannot read the new
records.** This also affects keys nested in cached objects, sessions,
queued jobs and other shared data.

1. Find every reader and writer, including background workers. Check your
   lockfile for transitive updates. Back up persistent data and test a
   restore with representative records and any custom key classes.
2. Pause writes and drain or stop old workers. Upgrade every reader and
   restart long-lived processes before resuming writes. Old records can
   stay in place. The next native serialization writes the new format.
3. Before rolling back, pause writes again. Keep a compatible reader for
   new records or restore compatible data and reconcile intervening writes.
   Rebuild disposable caches. A code-only rollback after new writes is unsafe.

String casts, JSON and the direct `$key->serialize()` payload stay the
same. The new methods honor custom `serialize()` and `unserialize()`
hooks. When a subclass inherits both hooks, PHP serializes object and
array data with the surrounding record to preserve shared references.
Custom string payloads are separate from that record. If your hooks
serialize shared objects, test their identity after a round trip and
use paired `__serialize()` and `__unserialize()` methods for references
that must cross the payload boundary. Test both formats with your
subclasses. Only deserialize trusted data.

UUIDs still require Ramsey UUID 3.x. On PHP 8.4 and later its factory
emits a deprecation when first loaded. Check UUID creation and restoration
with your application's error handler before upgrading. Ramsey UUID 4.x
changes the return type of `getHex()` and cannot be substituted directly.

## Basic Usage

### Basic `Key` class

Usage of the basic `BrightNucleus\Keys\Key` class is very simple, you just instantiate it by passing the actual value you want to use as a key through the constructor.
 
Example:

```php
<?php namespace Vendor\Package;

use BrightNucleus\Keys\Key;

$key = new Key('my_option');
echo $key;
// Output: 'my_option'
```

### `UUID` class

An UUID is a ["Universally Unique IDentifier"](https://en.wikipedia.org/wiki/Universally_unique_identifier).

To use the `BrightNucleus\Keys\UUID` class, you should instantiate it through one of the named constructors:

* `UUID::uuid1()`: Generate a version 1 (time-based) UUID object.
* `UUID::uuid3($namespace, $name)`: Generate a version 3 (name-based and hashed with MD5) UUID object.
* `UUID::uuid4()`: Generate a version 4 (random) UUID object.
* `UUID::uuid5($namespace, $name)`: Generate a version 5 (name-based and hashed with SHA1) UUID object.
 
Example:

```php
<?php namespace Vendor\Package;

use BrightNucleus\Keys\UUID;

$randomUUID = UUID::uuid4();
echo $randomUUID;
// Output: random UUID, in a format similar to '123e4567-e89b-12d3-a456-426655440000'

$hashedUUID = UUID::uuid5(UUID::NAMESPACE_URL, 'https://www.brightnucleus.com');
echo $hashedUUID;
// Output: '63ab6383-0ad4-559a-b16b-afcec9cc77e9'
```

## Advanced Usage

You can extend the `BrightNucleus\Keys\Key` class to provide your own unique scheme for providing identifiers. Ensure that both the validation as well as the serialization features work as intended for your custom implementation.

Example:

```php
<?php namespace Vendor\Package;

use BrightNucleus\Keys\Key;

class TimestampedKey extends Key
{

    /**
     * Initialize a new TimestampedKey object.
     */
    public function __construct()
    {
        $dateTime = new \DateTimeImmutable();
        $this->data = $dateTime->getTimestamp();
    }
}

$key = new TimestampedKey();
echo $key;
// Output: Unix timestamp value in the format '1499248161';
```

## Contributing

All feedback / bug reports / pull requests are welcome.

## License

Copyright (c) 2017 Alain Schlesser, Bright Nucleus

This code is licensed under the [MIT License](LICENSE).
