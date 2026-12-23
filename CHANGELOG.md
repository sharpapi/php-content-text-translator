# Changelog

All notable changes to `sharpapi/php-content-text-translator` will be documented in this file.

## 1.1.0 - 2026-12-23

- Added optional `glossary` (up to 200 terms, as `source => target` map or `['source' => ..., 'target' => ...]` pairs) and `doNotTranslate` (up to 200 terms kept as written) arguments to `translateText()`. Omitting them sends the same request as before.
- Allow Guzzle 8 (`guzzlehttp/guzzle` `^7.8.2|^8.0`), so the package installs in a new Laravel 13 app without downgrading Guzzle.
- Docs: added a Links section with the product page, related APIs and the company behind SharpAPI.

## 1.0.0 - 2026-01-09
- Initial release
