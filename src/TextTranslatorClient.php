<?php

declare(strict_types=1);

namespace SharpAPI\ContentTranslator;

use GuzzleHttp\Exception\GuzzleException;
use SharpAPI\Core\Client\SharpApiClient;

/**
 * Advanced text translator powered by AI - supports 80+ languages
 *
 * @package SharpAPI\ContentTranslator
 * @api
 */
class TextTranslatorClient extends SharpApiClient
{
    public function __construct(
        string $apiKey,
        ?string $apiBaseUrl = 'https://sharpapi.com/api/v1',
        ?string $userAgent = 'SharpAPIPHPContentTranslator/1.0.0'
    ) {
        parent::__construct($apiKey, $apiBaseUrl, $userAgent);
    }

    /**
     * Translate text to the specified language
     *
     * @param string $content The text content to translate
     * @param string $toLanguage Target language for translation
     * @param string $fromLanguage Source language (default: English)
     * @param string|null $voiceTone Optional tone of voice for the translation
     * @param string|null $context Optional additional context for better translation
     * @param array<int, array{source: string, target: string}>|array<string, string> $glossary Optional, up to 200 terms
     *        that must be translated this way: a list of ['source' => ..., 'target' => ...] pairs or a source => target map
     * @param list<string> $doNotTranslate Optional, up to 200 terms kept exactly as written, such as brand names
     * @return string Status URL for polling the job result
     * @throws GuzzleException
     * @api
     */
    public function translateText(
        string $content,
        string $toLanguage,
        string $fromLanguage = 'English',
        ?string $voiceTone = null,
        ?string $context = null,
        array $glossary = [],
        array $doNotTranslate = []
    ): string {
        $data = array_filter([
            'content' => $content,
            'language' => $toLanguage,
            'from_language' => $fromLanguage,
            'voice_tone' => $voiceTone,
            'context' => $context,
        ], fn($v) => $v !== null);

        if ($glossary !== []) {
            $data['glossary'] = $this->glossaryPairs($glossary);
        }
        if ($doNotTranslate !== []) {
            $data['do_not_translate'] = array_values($doNotTranslate);
        }

        $response = $this->makeRequest('POST', '/content/translate', $data);

        return $this->parseStatusUrl($response);
    }

    /**
     * Turns a source => target map into the list of pairs the API documents; a list is kept as it is.
     *
     * @param array<int, array{source: string, target: string}>|array<string, string> $glossary
     * @return list<array{source: string, target: string}>
     */
    private function glossaryPairs(array $glossary): array
    {
        if (array_is_list($glossary)) {
            return $glossary;
        }

        $pairs = [];
        foreach ($glossary as $source => $target) {
            $pairs[] = ['source' => (string) $source, 'target' => $target];
        }

        return $pairs;
    }
}
