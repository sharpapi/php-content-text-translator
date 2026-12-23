![SharpAPI GitHub cover](https://sharpapi.com/sharpapi-github-laravel-bg.jpg "SharpAPI PHP Client")

# Content Text Translator API for PHP

## 📝 Advanced text translator powered by AI - supports 80+ languages

[![Latest Version on Packagist](https://img.shields.io/packagist/v/sharpapi/php-content-text-translator.svg?style=flat-square)](https://packagist.org/packages/sharpapi/php-content-text-translator)
[![Total Downloads](https://img.shields.io/packagist/dt/sharpapi/php-content-text-translator.svg?style=flat-square)](https://packagist.org/packages/sharpapi/php-content-text-translator)

Check the full documentation on the [Content Text Translator API for PHP API](https://sharpapi.com/en/catalog/ai/content-marketing-automation/advanced-text-translator) page.

---

## Quick Links

| Resource | Link |
|----------|------|
| **Main API Documentation** | [Authorization, Webhooks, Polling & More](https://documenter.getpostman.com/view/31106842/2s9Ye8faUp) |
| **Postman Documentation** | [View Docs](https://documenter.getpostman.com/view/31106842/2sBXVeGsRP) |
| **Product Details** | [SharpAPI.com](https://sharpapi.com/en/catalog/ai/content-marketing-automation/advanced-text-translator) |
| **SDK Libraries** | [GitHub - SharpAPI SDKs](https://github.com/sharpapi) |

---

## Requirements

- PHP >= 8.0

---

## Installation

### Step 1. Install the package via Composer:

```bash
composer require sharpapi/php-content-text-translator
```

### Step 2. Visit [SharpAPI](https://sharpapi.com/) to get your API key.

---
## Laravel Integration

Building a Laravel application? Check the Laravel package version for better integration.

---

## What it does

Advanced text translator powered by AI - supports 80+ languages

---

## Usage
```php
<?php

require __DIR__ . '/vendor/autoload.php';

use SharpAPI\ContentTranslator\TextTranslatorClient;
use GuzzleHttp\Exception\GuzzleException;

$apiKey = 'your_api_key_here';
$client = new TextTranslatorClient(apiKey: $apiKey);

try {
    $statusUrl = $client->translateText(
        content: 'Hello, world!',
        toLanguage: 'Spanish',
        fromLanguage: 'English'
    );

    // Optional: Configure polling
    $client->setApiJobStatusPollingInterval(10);
    $client->setApiJobStatusPollingWait(180);

    // Fetch results (polls automatically)
    $result = $client->fetchResults($statusUrl);
    $resultData = $result->getResultJson();

    echo $resultData;
} catch (GuzzleException $e) {
    echo "API error: " . $e->getMessage();
}
```

### Glossary and terms to keep

Two optional arguments control how specific terms come out:

- `glossary`: up to 200 terms that must be translated a given way, as a `source => target` map or a list of `['source' => ..., 'target' => ...]` pairs.
- `doNotTranslate`: up to 200 terms kept exactly as written, such as brand and product names.

```php
$statusUrl = $client->translateText(
    content: 'Acme sends the invoice with every order.',
    toLanguage: 'German',
    glossary: ['invoice' => 'Rechnung', 'order' => 'Bestellung'],
    doNotTranslate: ['Acme'],
);
```

---

## Example Response
```json

{
    "data": {
        "type": "api_job_result",
        "id": "5de4887a-0dfd-49b6-8edb-9280e468c210",
        "attributes": {
            "status": "success",
            "type": "content_translate",
            "result": {
                "content": "The rise in sea levels threatens to engulf the Maldives where fresh water is already starting to run out, but the new president of the Indian Ocean archipelago refuses any relocation of its population abroad. In an interview with AFP, President Mohamed Muizzu, a 45-year-old civil engineering graduate trained in the United Kingdom, instead promises an ambitious program of land rehabilitation and island elevation, which environmental organizations criticize.",
                "to_language": "English",
                "from_language": "French"
            }
        }
    }
}

```
---

## Links

Learn more about the [Advanced Text Translator API](https://sharpapi.com/en/catalog/ai/content-marketing-automation/advanced-text-translator) on SharpAPI.com.

Related APIs on SharpAPI.com:

- [Document Translation API](https://sharpapi.com/en/catalog/ai/content-marketing-automation/document-translator)
- [Proofread & Grammar Checker API](https://sharpapi.com/en/catalog/ai/content-marketing-automation/proofread-grammar-checker)
- [Paraphrase Text API](https://sharpapi.com/en/catalog/ai/content-marketing-automation/paraphrase-text)

SharpAPI is a product of [A2Z WEB PTE. LTD.](https://a2zweb.co/).

---

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

---

## Credits

- [A2Z WEB LTD](https://github.com/a2zwebltd)
- [Dawid Makowski](https://github.com/makowskid)
- Boost your [PHP AI](https://sharpapi.com/) capabilities!

---

## License

[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE.md)

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.

---

## Social Media

🚀 For the latest news, tutorials, and case studies, don't forget to follow us on:
- [SharpAPI X (formerly Twitter)](https://x.com/SharpAPI)
- [SharpAPI YouTube](https://www.youtube.com/@SharpAPI)
- [SharpAPI Vimeo](https://vimeo.com/SharpAPI)
- [SharpAPI LinkedIn](https://www.linkedin.com/products/a2z-web-ltd-sharpapicom-automate-with-aipowered-api/)
- [SharpAPI Facebook](https://www.facebook.com/profile.php?id=61554115896974)
