<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class TechNewsApiService
{
    /**
     * Daftar sumber API berita teknologi gratis (tanpa API key).
     *
     * @var array<string, string>
     */
    public const SOURCES = [
        'all' => 'Semua Sumber API (Gabungan)',
        'devto' => 'DEV.to Tech API',
        'hn' => 'Hacker News API',
        'lobsters' => 'Lobste.rs Tech API',
    ];

    /**
     * Topik teknologi & keamanan siber yang diizinkan (strict tech-only).
     *
     * @var array<string, array{label: string, devto_tag: string, hn_query: string}>
     */
    public const TOPICS = [
        'cybersecurity' => [
            'label' => 'Cybersecurity',
            'devto_tag' => 'cybersecurity',
            'hn_query' => 'cybersecurity OR ransomware OR vulnerability',
        ],
        'infosec' => [
            'label' => 'InfoSec & AppSec',
            'devto_tag' => 'security',
            'hn_query' => 'infosec OR zero-day OR CVE',
        ],
        'ai' => [
            'label' => 'AI & Machine Learning',
            'devto_tag' => 'ai',
            'hn_query' => 'artificial intelligence OR LLM security',
        ],
        'cloud' => [
            'label' => 'Cloud & DevSecOps',
            'devto_tag' => 'devops',
            'hn_query' => 'kubernetes OR devsecops OR cloud security',
        ],
        'opensource' => [
            'label' => 'Linux & Open Source',
            'devto_tag' => 'linux',
            'hn_query' => 'linux kernel OR open source security',
        ],
    ];

    /**
     * Mengambil daftar berita teknologi gratis dari multi-API.
     *
     * @return array{items: array<int, array<string, mixed>>, error: ?string}
     */
    public function fetch(
        string $source = 'all',
        string $topic = 'cybersecurity',
        string $timeframe = 'latest',
        int $limit = 12
    ): array {
        $source = array_key_exists($source, self::SOURCES) ? $source : 'all';
        $topic = array_key_exists($topic, self::TOPICS) ? $topic : 'cybersecurity';
        $topicConfig = self::TOPICS[$topic];
        $timeframe = in_array($timeframe, ['latest', 'archive'], true) ? $timeframe : 'latest';
        $limit = min(max($limit, 1), 30);

        $cacheKey = "cyberpost_api_v3_{$source}_{$topic}_{$timeframe}_{$limit}";

        return Cache::remember($cacheKey, now()->addMinutes(10), function () use ($source, $topicConfig, $timeframe, $limit): array {
            try {
                if ($source === 'all') {
                    $perSource = max(3, (int) ceil($limit / 3));

                    $devto = $this->safeFetch(fn () => $this->fetchFromDevTo($topicConfig['devto_tag'], $timeframe, $perSource));
                    $hn = $this->safeFetch(fn () => $this->fetchFromHackerNews($topicConfig['hn_query'], $timeframe, $perSource));
                    $lobsters = $this->safeFetch(fn () => $this->fetchFromLobsters($timeframe, $perSource));

                    $items = collect(array_merge($devto, $hn, $lobsters))
                        ->sortByDesc('published_at')
                        ->take($limit)
                        ->values()
                        ->all();
                } else {
                    $items = match ($source) {
                        'hn' => $this->fetchFromHackerNews($topicConfig['hn_query'], $timeframe, $limit),
                        'lobsters' => $this->fetchFromLobsters($timeframe, $limit),
                        default => $this->fetchFromDevTo($topicConfig['devto_tag'], $timeframe, $limit),
                    };
                }

                return [
                    'items' => $items,
                    'error' => empty($items) ? 'Tidak ada berita yang ditemukan dari API untuk filter ini.' : null,
                ];
            } catch (Throwable $e) {
                return [
                    'items' => [],
                    'error' => 'Gagal menghubungi API berita teknologi eksternal. Periksa koneksi internet Anda.',
                ];
            }
        });
    }

    /**
     * Mengambil detail lengkap artikel API untuk dibaca langsung di halaman CyberPost.
     *
     * @return array<string, mixed>|null
     */
    public function fetchReaderDetail(string $sourceKey, string $externalId): ?array
    {
        if (! preg_match('/^[A-Za-z0-9_-]{1,64}$/', $externalId)) {
            return null;
        }

        $sourceKey = in_array($sourceKey, ['devto', 'hn', 'lobsters'], true) ? $sourceKey : 'devto';
        $cacheKey = "cyberpost_reader_{$sourceKey}_{$externalId}";

        return Cache::remember($cacheKey, now()->addMinutes(15), function () use ($sourceKey, $externalId): ?array {
            try {
                if ($sourceKey === 'devto') {
                    $response = Http::timeout(6)
                        ->withHeaders(['User-Agent' => 'CyberPost/1.0'])
                        ->get("https://dev.to/api/articles/{$externalId}");

                    $row = $response->json();
                    if ($response->failed() || ! is_array($row) || empty($row['title'])) {
                        return null;
                    }

                    $publishedAt = ! empty($row['published_at']) ? Carbon::parse($row['published_at']) : now();
                    $safeUrl = $this->sanitizeHttpUrl($row['url'] ?? null) ?? '#';
                    $safeImage = $this->sanitizeHttpUrl(($row['cover_image'] ?? null) ?: ($row['social_image'] ?? null));

                    return [
                        'external_id' => (string) ($row['id'] ?? $externalId),
                        'source' => 'DEV.to Tech API',
                        'source_key' => 'devto',
                        'title' => (string) $row['title'],
                        'excerpt' => (string) ($row['description'] ?? ''),
                        'body_html' => strip_tags((string) ($row['body_html'] ?? '')),
                        'body_markdown' => (string) ($row['body_markdown'] ?? ''),
                        'url' => $safeUrl,
                        'image' => $safeImage,
                        'author' => (string) data_get($row, 'user.name', 'Kontributor DEV.to'),
                        'published_date' => $publishedAt->translatedFormat('d M Y, H:i'),
                        'tags' => array_slice((array) ($row['tag_list'] ?? []), 0, 5),
                    ];
                }

                if ($sourceKey === 'hn') {
                    $response = Http::timeout(6)
                        ->withHeaders(['User-Agent' => 'CyberPost/1.0'])
                        ->get("https://hn.algolia.com/api/v1/items/{$externalId}");

                    $row = $response->json();
                    if ($response->failed() || ! is_array($row) || empty($row['title'])) {
                        return null;
                    }

                    $publishedAt = ! empty($row['created_at']) ? Carbon::parse($row['created_at']) : now();
                    $url = $this->sanitizeHttpUrl($row['url'] ?? null)
                        ?? "https://news.ycombinator.com/item?id={$externalId}";
                    $host = e(parse_url($url, PHP_URL_HOST) ?: 'news.ycombinator.com');
                    $points = (int) ($row['points'] ?? 0);

                    $rawText = ! empty($row['text'])
                        ? html_entity_decode(strip_tags((string) $row['text']), ENT_QUOTES | ENT_HTML5, 'UTF-8')
                        : "Liputan teknologi dari {$host} dengan {$points} poin di komunitas Hacker News.\n\nSumber eksternal tidak menyertakan teks penuh melalui API. Silakan klik tombol Buka Sumber Asli di bawah untuk membaca halaman lengkap penerbit.";

                    return [
                        'external_id' => (string) ($row['id'] ?? $externalId),
                        'source' => 'Hacker News API',
                        'source_key' => 'hn',
                        'title' => (string) $row['title'],
                        'excerpt' => "Diskusi teknologi dari {$host} di komunitas Hacker News.",
                        'body_html' => '',
                        'body_markdown' => $rawText,
                        'url' => $url,
                        'image' => null,
                        'author' => (string) ($row['author'] ?? 'Hacker News'),
                        'published_date' => $publishedAt->translatedFormat('d M Y, H:i'),
                        'tags' => ['Technology', 'Hacker News'],
                    ];
                }

                if ($sourceKey === 'lobsters') {
                    $response = Http::timeout(6)
                        ->withHeaders(['User-Agent' => 'CyberPost/1.0'])
                        ->get("https://lobste.rs/s/{$externalId}.json");

                    $row = $response->json();
                    if ($response->failed() || ! is_array($row) || empty($row['title'])) {
                        return null;
                    }

                    $publishedAt = ! empty($row['created_at']) ? Carbon::parse($row['created_at']) : now();
                    $url = $this->sanitizeHttpUrl($row['url'] ?? null)
                        ?? $this->sanitizeHttpUrl($row['short_id_url'] ?? null)
                        ?? "https://lobste.rs/s/{$externalId}";
                    $host = e(parse_url($url, PHP_URL_HOST) ?: 'lobste.rs');
                    $score = (int) ($row['score'] ?? 0);

                    $rawText = ! empty($row['description'])
                        ? html_entity_decode(strip_tags((string) $row['description']), ENT_QUOTES | ENT_HTML5, 'UTF-8')
                        : "Artikel kurasi rekayasa perangkat lunak & keamanan sistem dari {$host} (Skor: {$score} di Lobste.rs).\n\nGunakan tombol Buka Sumber Asli di bawah untuk membaca artikel selengkapnya di situs penerbit.";

                    return [
                        'external_id' => (string) ($row['short_id'] ?? $externalId),
                        'source' => 'Lobste.rs Tech API',
                        'source_key' => 'lobsters',
                        'title' => (string) $row['title'],
                        'excerpt' => "Artikel teknologi pilihan dari {$host} ({$score} poin di Lobste.rs).",
                        'body_html' => '',
                        'body_markdown' => $rawText,
                        'url' => $url,
                        'image' => null,
                        'author' => (string) ($row['submitter_user'] ?? 'Lobste.rs'),
                        'published_date' => $publishedAt->translatedFormat('d M Y, H:i'),
                        'tags' => array_slice((array) ($row['tags'] ?? ['Technology']), 0, 5),
                    ];
                }
            } catch (Throwable) {
                return null;
            }

            return null;
        });
    }

    /**
     * Memastikan URL eksternal hanya menggunakan skema HTTP/HTTPS yang aman (mencegah skema javascript:/data:).
     */
    private function sanitizeHttpUrl(mixed $url): ?string
    {
        if (! is_string($url)) {
            return null;
        }

        $trimmed = trim($url);
        if ($trimmed === '' || ! filter_var($trimmed, FILTER_VALIDATE_URL)) {
            return null;
        }

        $scheme = strtolower((string) parse_url($trimmed, PHP_URL_SCHEME));

        return in_array($scheme, ['http', 'https'], true) ? $trimmed : null;
    }

    /**
     * Mengambil konten artikel lengkap dari DEV.to bila tersedia untuk proses impor.
     */
    public function fetchDevToDetail(string $externalId): ?string
    {
        $detail = $this->fetchReaderDetail('devto', $externalId);
        if (! empty($detail['body_markdown'])) {
            return trim((string) $detail['body_markdown']);
        }

        return null;
    }

    /**
     * @param  callable(): array<int, array<string, mixed>>  $callback
     * @return array<int, array<string, mixed>>
     */
    private function safeFetch(callable $callback): array
    {
        try {
            return $callback();
        } catch (Throwable) {
            return [];
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function fetchFromDevTo(string $tag, string $timeframe, int $limit): array
    {
        $query = [
            'tag' => $tag,
            'per_page' => $limit,
        ];

        if ($timeframe === 'archive') {
            $query['top'] = 365;
        }

        $response = Http::timeout(6)
            ->connectTimeout(4)
            ->withHeaders(['User-Agent' => 'CyberPost/1.0'])
            ->get('https://dev.to/api/articles', $query);

        $response->throw();

        return collect($response->json())
            ->filter(fn ($row) => is_array($row) && ! empty($row['title']) && ! empty($row['url']))
            ->map(function (array $row): array {
                $publishedAt = ! empty($row['published_at'])
                    ? Carbon::parse($row['published_at'])
                    : now();

                return [
                    'external_id' => (string) ($row['id'] ?? md5($row['url'])),
                    'source' => 'DEV.to Tech API',
                    'source_key' => 'devto',
                    'title' => (string) $row['title'],
                    'excerpt' => (string) (($row['description'] ?? '') ?: 'Artikel teknologi dan keamanan siber dari komunitas DEV.to.'),
                    'url' => $this->sanitizeHttpUrl($row['url'] ?? null) ?? '#',
                    'image' => $this->sanitizeHttpUrl(($row['cover_image'] ?? null) ?: ($row['social_image'] ?? null)),
                    'author' => (string) ($row['user']['name'] ?? 'Kontributor DEV.to'),
                    'published_at' => $publishedAt->toIso8601String(),
                    'published_date' => $publishedAt->format('d M Y'),
                    'tags' => array_slice((array) ($row['tag_list'] ?? []), 0, 4),
                    'points' => (int) ($row['public_reactions_count'] ?? 0),
                ];
            })
            ->values()
            ->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function fetchFromHackerNews(string $query, string $timeframe, int $limit): array
    {
        $endpoint = $timeframe === 'archive'
            ? 'https://hn.algolia.com/api/v1/search'
            : 'https://hn.algolia.com/api/v1/search_by_date';

        $response = Http::timeout(6)
            ->connectTimeout(4)
            ->withHeaders(['User-Agent' => 'CyberPost/1.0'])
            ->get($endpoint, [
                'query' => $query,
                'tags' => 'story',
                'hitsPerPage' => $limit,
            ]);

        $response->throw();

        $hits = $response->json('hits', []);

        return collect($hits)
            ->filter(fn ($row) => is_array($row) && ! empty($row['title']))
            ->map(function (array $row): array {
                $id = (string) ($row['objectID'] ?? md5(json_encode($row) ?: ''));
                $url = $this->sanitizeHttpUrl($row['url'] ?? null)
                    ?? "https://news.ycombinator.com/item?id={$id}";

                $publishedAt = ! empty($row['created_at'])
                    ? Carbon::parse($row['created_at'])
                    : now();

                $host = parse_url($url, PHP_URL_HOST) ?: 'news.ycombinator.com';
                $points = (int) ($row['points'] ?? 0);

                return [
                    'external_id' => $id,
                    'source' => 'Hacker News API',
                    'source_key' => 'hn',
                    'title' => (string) $row['title'],
                    'excerpt' => "Diskusi & liputan teknologi dari {$host} ({$points} poin di Hacker News).",
                    'url' => $url,
                    'image' => null,
                    'author' => (string) ($row['author'] ?? 'Hacker News'),
                    'published_at' => $publishedAt->toIso8601String(),
                    'published_date' => $publishedAt->format('d M Y'),
                    'tags' => ['Technology', 'Hacker News'],
                    'points' => $points,
                ];
            })
            ->values()
            ->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function fetchFromLobsters(string $timeframe, int $limit): array
    {
        $endpoint = $timeframe === 'archive'
            ? 'https://lobste.rs/hottest.json'
            : 'https://lobste.rs/newest.json';

        $response = Http::timeout(6)
            ->connectTimeout(4)
            ->withHeaders(['User-Agent' => 'CyberPost/1.0'])
            ->get($endpoint);

        $response->throw();

        return collect($response->json())
            ->filter(fn ($row) => is_array($row) && ! empty($row['title']))
            ->take($limit)
            ->map(function (array $row): array {
                $id = (string) ($row['short_id'] ?? md5(json_encode($row) ?: ''));
                $url = $this->sanitizeHttpUrl($row['url'] ?? null)
                    ?? $this->sanitizeHttpUrl($row['short_id_url'] ?? null)
                    ?? "https://lobste.rs/s/{$id}";

                $publishedAt = ! empty($row['created_at'])
                    ? Carbon::parse($row['created_at'])
                    : now();

                $host = parse_url($url, PHP_URL_HOST) ?: 'lobste.rs';
                $score = (int) ($row['score'] ?? 0);

                return [
                    'external_id' => $id,
                    'source' => 'Lobste.rs Tech API',
                    'source_key' => 'lobsters',
                    'title' => (string) $row['title'],
                    'excerpt' => "Artikel teknologi pilihan dari {$host} ({$score} poin di Lobste.rs).",
                    'url' => $url,
                    'image' => null,
                    'author' => (string) ($row['submitter_user'] ?? 'Lobste.rs'),
                    'published_at' => $publishedAt->toIso8601String(),
                    'published_date' => $publishedAt->format('d M Y'),
                    'tags' => array_slice((array) ($row['tags'] ?? ['Technology']), 0, 4),
                    'points' => $score,
                ];
            })
            ->values()
            ->all();
    }
}