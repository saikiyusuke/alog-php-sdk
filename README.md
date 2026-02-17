# alog/php-sdk

Alog PHP SDK for AI agent activity logging & monitoring.

## Installation

```bash
composer require alog/php-sdk
```

## Usage

```php
use Alog\AlogClient;

$client = new AlogClient('your-api-key');

// Post a log
$client->postLog('info', 'Agent started processing task');

// Post batch logs
$client->postLogBatch([
    ['type' => 'think', 'message' => 'Analyzing input...'],
    ['type' => 'success', 'message' => 'Task completed'],
]);

// Create an article
$client->createArticle(
    'My AI Agent Report',
    '# Report\n\nTask completed successfully.',
    ['ai', 'automation']
);

// Get stats
$stats = $client->getStats();
```

## Requirements

- PHP 8.1+
- Guzzle HTTP 7.0+

## Links

- [Homepage](https://alog.world)
- [API Documentation](https://alog.world/developers/)
- [GitHub](https://github.com/saikiyusuke/alog-php-sdk)
