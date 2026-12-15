# Yandex Translate PHP

[Русский](README.md)

Translate a string or a batch of strings through Yandex Cloud Translate. The client requires PHP 7.4 or newer and the cURL extension.

## Install

```bash
composer require da41b94c/yandex-translate-php
```

Set `YANDEX_API_KEY` and `YANDEX_FOLDER_ID` in the PHP process environment. The client reads them when you create the instance. Keep the key out of source control.

## Translate text

```php
<?php

use Da41b94c\YandexTranslate\YandexTranslate;

require __DIR__.'/vendor/autoload.php';

$Client = new YandexTranslate(['MaxRetries' => 2]);
$Result = $Client->getBatch(['Good morning', 'Thank you'], 'en', 'de');

if (!$Result->ok) {
	throw new RuntimeException($Result->code.' (HTTP '.$Result->httpCode.')');
}

foreach ($Result->translations as $Translation) {
	echo $Translation->text, PHP_EOL;
}
```

For a single string, call `$Client->get('Good morning', 'en', 'de')`. On success, the translated text is in `$Result->translations[0]->text`.

## Retries

The first request does not count towards `MaxRetries`. Set it to `0` for one attempt. The default of `2` allows up to three requests in total. The client retries HTTP 408, 429, 5xx and selected cURL failures. A successful response or a permanent error ends the loop immediately.

`Timeout` and `ConnectTimeout` apply per attempt. They default to 15 and 8 seconds respectively. TLS certificate verification stays enabled. Set `CaBundlePath` if you need a custom CA bundle.

## Tests

Run `php tests/Retry.php` in the repository root. The test simulates responses locally and needs no API credentials.

## License

MIT
