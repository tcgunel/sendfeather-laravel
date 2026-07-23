# Sendfeather Laravel

Laravel mail transport and API client for [Sendfeather](https://sendfeather.email).

## Installation

Until this package is published to Packagist, install it from GitHub as a VCS repository.

Add the repository to your Laravel application's `composer.json`:

```json
{
    "repositories": [
        {
            "type": "vcs",
            "url": "https://github.com/vijaythecoder/sendfeather-laravel"
        }
    ]
}
```

Then install the package:

```bash
composer require sendfeather/laravel:^0.1
```

## Configuration

Add the Sendfeather mailer to `config/mail.php`:

```php
'sendfeather' => [
    'transport' => 'sendfeather',
],
```

Configure your environment:

```env
MAIL_MAILER=sendfeather
MAIL_FROM_ADDRESS=receipts@mail.sendfeather.email
MAIL_FROM_NAME="Sendfeather"

SENDFEATHER_ENDPOINT=https://api.sendfeather.email
SENDFEATHER_API_KEY=ls_your_full_api_key
SENDFEATHER_TIMEOUT=15
```

Clear cached configuration after changing mail settings:

```bash
php artisan config:clear
```

## Usage

Use Laravel mail as usual:

```php
use Illuminate\Support\Facades\Mail;

Mail::raw('Hello from Laravel through Sendfeather.', function ($message) {
    $message
        ->to('person@example.com')
        ->subject('Sendfeather test');
});
```

Or call the Sendfeather API client directly:

```php
use Sendfeather\Laravel\Facades\Sendfeather;

$response = Sendfeather::emails()->send([
    'from' => 'Sendfeather <receipts@mail.sendfeather.email>',
    'to' => ['person@example.com'],
    'subject' => 'Direct Sendfeather API test',
    'text' => 'Hello from Sendfeather.',
]);
```

## License

The Sendfeather Laravel package is open-sourced software licensed under the MIT license.
