# Sendfeather Laravel

Laravel mail transport and API client for [Sendfeather](https://sendfeather.email).

## Do you need this?

Often not. Laravel's built-in `smtp` mailer works against the Sendfeather SMTP
gateway with no package, no dependency, and nothing to keep up to date.

Reach for this driver when you want the HTTP API instead:

- One HTTPS round trip rather than an SMTP connection, `EHLO`, `AUTH`,
  `MAIL FROM`, `RCPT TO`, `DATA`, `QUIT` — noticeable when a send blocks a
  web request.
- Works where outbound 587/465/2525 is blocked, which is most PaaS hosts.
- Returns the Sendfeather message id synchronously, so a record can link
  straight to its delivery timeline.
- Structured errors for throttling, suppressed recipients, and unverified
  domains, instead of SMTP status codes the framework swallows.

## Installation

**This package is not published yet.** It lives inside the
[Sendfeather](https://github.com/tcgunel/sendfeather) repository at
`packages/sendfeather-laravel`; it is not on Packagist and has no repository of
its own, so `composer require sendfeather/laravel` cannot resolve it.

Until it is published, point a path repository at a local checkout:

```json
{
    "repositories": [
        {
            "type": "path",
            "url": "../sendfeather/packages/sendfeather-laravel"
        }
    ]
}
```

```bash
composer require sendfeather/laravel:@dev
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
