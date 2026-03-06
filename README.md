# YEB HtmlGeneratorAPI

PHP SDK for the YEB HTML Generator API. Generate HTML blocks and full documents with AI.

Works standalone (plain PHP) or with Laravel (Facade + auto-discovery).

## Requirements

- PHP 8.1+
- cURL extension
- [YEB API Key](https://yeb.to) (free tier available)

## Installation

```bash
composer require yebto/html-generator-api
```

## Standalone Usage

```php
use Yebto\HtmlGeneratorAPI\HtmlGeneratorAPI;

$api = new HtmlGeneratorAPI(['key' => 'your-api-key']);
$result = $api->block('example');
```

## Laravel Usage

Add your API key to `.env`:

```
YEB_KEY_ID=your-api-key
```

Use via Facade:

```php
use HtmlGeneratorAPI;

$result = HtmlGeneratorAPI::block('example');
```

Or via dependency injection:

```php
use Yebto\HtmlGeneratorAPI\HtmlGeneratorAPI;

public function handle(HtmlGeneratorAPI $api)
{
    $result = $api->block('example');
}
```

### Publish Config

```bash
php artisan vendor:publish --tag=yebto-html-generator-config
```

## Available Methods

| Method | Description |
|--------|-------------|
| `block($prompt)` | Generate an HTML block from a prompt |
| `document($prompt)` | Generate a full HTML document from a prompt |


All methods accept an optional `$extra` array parameter for additional API options.

## Error Handling

```php
use Yebto\ApiClient\Exceptions\ApiException;
use Yebto\ApiClient\Exceptions\AuthenticationException;
use Yebto\ApiClient\Exceptions\RateLimitException;

try {
    $result = $api->block('example');
} catch (AuthenticationException $e) {
    // Missing or invalid API key (401)
} catch (RateLimitException $e) {
    // Too many requests (429)
} catch (ApiException $e) {
    echo $e->getMessage();
    echo $e->getHttpCode();
}
```

## Free API Access

Register at [yeb.to](https://yeb.to) with Google OAuth to get a free API key.

## Support

- Documentation: [docs.yeb.to](https://docs.yeb.to)
- Email: support@yeb.to
- Issues: [GitHub Issues](https://github.com/yebto/html-generator-api/issues)

## License

MIT - NETOX Ltd.
