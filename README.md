# Profanitycheck.dev Client

This package provides a client to communicate with the Profanitycheck.dev API.

## Requirements

* PHP ^8.4
* Laravel ^12.0

## Installation

You can install this package via Composer:

```bash
composer require bobwez98/laravel-profanity-check-client
```

#### Usage

The facade can be used to talk to the API.

```php
use BobWez98\ProfanityCheckClient\Facades\Profanity;

$result = Profanity::check('Check this string on profanity.');
```

## Quality

To ensure the quality of this package, run the following command:

```bash
composer quality
```

This will execute three tasks:

1. Makes sure all tests are passed
2. Checks for any issues using static code analysis
3. Checks if the code is correctly formatted

## Credits

- [Bob Wezelman](https://github.com/BobWez98)
- [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE) for more information.
