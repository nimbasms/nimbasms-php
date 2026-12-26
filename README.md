# nimbasms-php

A PHP module for communicating with Nimba SMS API.

This version only reads the account. To send messages, call the
[HTTP API](https://developers.nimbasms.com) from your server.

## Installation

The package is not published on Packagist yet. Declare this repository in your
`composer.json`:

```json
{
  "repositories": [
    { "type": "vcs", "url": "https://github.com/nimbasms/nimbasms-php" }
  ],
  "require": { "nimbasms/nimbasms": "dev-main" }
}
```

## Usage

Keep the credentials in the environment of your server, never in the code.

```php
require_once __DIR__ . '/vendor/autoload.php';

$client = new NimbaSMS\Client(getenv('NIMBA_SID'), getenv('NIMBA_SECRET_TOKEN'));
$account = $client->accounts()->get();
```
