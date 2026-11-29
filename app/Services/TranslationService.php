<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;
use RuntimeException;

class TranslationService
{
    /**
     * Menerjemahkan teks dua arah antara Bahasa Indonesia (id) dan Bahasa Inggris (en).
     * Menggunakan MyMemory API & Google Translate GTX endpoint gratis (tanpa API key) dengan fallback otomatis & caching.
     */
    public function translate(string $text, string $targetLang = 'id', ?string $sourceLang = null): array
    {
        $cleanText = trim($text);
        if ($cleanText === '') {
            return [
                'translated_text' => '',
                'source_lang' => $sourceLang ?? 'auto',
                'target_lang' => $targetLang,
                'provider' => 'none',
            ];
        }

        $targetLang = in_array(strtolower($targetLang), ['id', 'en'], true) ? strtolower($targetLang) : 'id';

        if (! $sourceLang || ! in_array(strtolower($sourceLang), ['id', 'en'], true)) {
            $sourceLang = $targetLang === 'id' ? 'en' : 'id';
        } else {
            $sourceLang = strtolower($sourceLang);
        }

        if ($sourceLang === $targetLang) {
            return [
                'translated_text' => $cleanText,
                'source_lang' => $sourceLang,
                'target_lang' => $targetLang,
                'provider' => 'passthrough',
            ];
        }

        $cacheKey = 'cyberpost_translate_' . md5("{$sourceLang}_{$targetLang}_{$cleanText}");

        return Cache::remember($cacheKey, now()->addHours(24), function () use ($cleanText, $sourceLang, $targetLang): array {
            $chunks = $this->splitIntoChunks($cleanText, 1400);
            $translatedChunks = [];
            $usedProvider = 'google-gtx';

            foreach ($chunks as $chunk) {
                $translated = $this->translateViaGoogleGtx($chunk, $sourceLang, $targetLang);

                if ($translated === null) {
                    $translated = $this->translateViaMyMemory($chunk, $sourceLang, $targetLang);
                    $usedProvider = 'mymemory';
                }

                if ($translated === null) {
                    throw new RuntimeException('All translation providers failed.');
                }

                $translatedChunks[] = $translated;
            }

            return [
                'translated_text' => implode("\n\n", $translatedChunks),
                'source_lang' => $sourceLang,
                'target_lang' => $targetLang,
                'provider' => $usedProvider,
            ];
        });
    }

    /**
     * Memecah teks panjang per paragraf agar tidak melebihi batas karakter API.
     *
     * @return array<int, string>
     */
    private function splitIntoChunks(string $text, int $maxLength = 1400): array
    {
        $paragraphs = preg_split("/\r\n|\n|\r/", $text) ?: [$text];
        $chunks = [];
        $current = '';

        foreach ($paragraphs as $paragraph) {
            if (mb_strlen($paragraph) > $maxLength) {
                if ($current !== '') {
                    $chunks[] = trim($current);
                    $current = '';
                }
                foreach (mb_str_split($paragraph, $maxLength) as $part) {
                    $chunks[] = $part;
                }
                continue;
            }

            $candidate = $current === '' ? $paragraph : $current . "\n" . $paragraph;
            if (mb_strlen($candidate) > $maxLength) {
                $chunks[] = trim($current);
                $current = $paragraph;
            } else {
                $current = $candidate;
            }
        }

        if (trim($current) !== '') {
            $chunks[] = trim($current);
        }

        return empty($chunks) ? [$text] : $chunks;
    }

    private function translateViaGoogleGtx(string $text, string $sourceLang, string $targetLang): ?string
    {
        try {
            $response = Http::timeout(8)
                ->withHeaders(['User-Agent' => 'CyberPost/1.0'])
                ->get('https://translate.googleapis.com/translate_a/single', [
                    'client' => 'gtx',
                    'sl' => $sourceLang,
                    'tl' => $targetLang,
                    'dt' => 't',
                    'q' => $text,
                ]);

            if ($response->failed()) {
                return null;
            }

            $data = $response->json();
            if (! is_array($data) || empty($data[0]) || ! is_array($data[0])) {
                return null;
            }

            $result = '';
            foreach ($data[0] as $segment) {
                if (isset($segment[0]) && is_string($segment[0])) {
                    $result .= $segment[0];
                }
            }

            return trim($result) !== '' ? trim($result) : null;
        } catch (ConnectionException) {
            return null;
        }
    }

    private function translateViaMyMemory(string $text, string $sourceLang, string $targetLang): ?string
    {
        try {
            $response = Http::timeout(8)
                ->withHeaders(['User-Agent' => 'CyberPost/1.0'])
                ->get('https://api.mymemory.translated.net/get', [
                    'q' => $text,
                    'langpair' => "{$sourceLang}|{$targetLang}",
                ]);

            if ($response->failed()) {
                return null;
            }

            $translated = $response->json('responseData.translatedText');

            return is_string($translated) && trim($translated) !== ''
                ? html_entity_decode(trim($translated), ENT_QUOTES | ENT_HTML5, 'UTF-8')
                : null;
        } catch (ConnectionException) {
            return null;
        }
    }
}
