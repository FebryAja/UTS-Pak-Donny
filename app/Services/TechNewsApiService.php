<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class TechNewsApiService
{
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
     * Mengambil daftar berita teknologi gratis dari API (DEV.to & Hacker News).
     *
     * @return array{items: array<int, array<string, mixed>>, error: ?string}
     */
    public function fetch(
        string $source = 'devto',
        string $topic = 'cybersecurity',
        string $timeframe = 'latest',
        int $limit = 9
    ): array {
        $topicConfig = self::TOPICS[$topic] ?? self::TOPICS['cybersecurity'];
        $source = in_array($source, ['devto', 'hn'], true) ? $source : 'devto';
        $timeframe = in_array($timeframe, ['latest', 'archive'], true) ? $timeframe : 'latest';

        $cacheKey = "cyberpost_api_v2_{$source}_{$topic}_{$timeframe}_{$limit}";

        return Cache::remember($cacheKey, now()->addMinutes(10), function () use ($source, $topicConfig, $timeframe, $limit): array {
            try {
                $items = $source === 'hn'
                    ? $this->fetchFromHackerNews($topicConfig['hn_query'], $timeframe, $limit)
                    : $this->fetchFromDevTo($topicConfig['devto_tag'], $timeframe, $limit);

                return [
                    'items' => $items,
                    'error' => null,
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
     * Mengambil konten artikel lengkap dari DEV.to bila tersedia untuk proses impor.
     */
    public function fetchDevToDetail(string $externalId): ?string
    {
        try {
            $response = Http::timeout(5)
                ->withHeaders(['User-Agent' => 'CyberPost/1.0'])
                ->get("https://dev.to/api/articles/{$externalId}");

            if ($response->successful()) {
                $body = $response->json('body_markdown');
                if (is_string($body) && trim($body) !== '') {
                    return trim($body);
                }
            }
        } catch (Throwable) {
            // Abaikan error detail dan gunakan fallback ringkasan.
        }

        return null;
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

        // Mode 'archive' mengambil artikel populer lama hingga 365 hari terakhir dari DEV.to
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
                    'excerpt' => (string) ($row['description'] ?: 'Artikel teknologi dan keamanan siber dari komunitas DEV.to.'),
                    'url' => (string) $row['url'],
                    'image' => $row['cover_image'] ?: ($row['social_image'] ?? null),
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
        // 'latest' memakai search_by_date; 'archive' memakai search (relevansi & poin tinggi termasuk berita lama)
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
                $id = (string) ($row['objectID'] ?? uniqid('hn_', true));
                $url = ! empty($row['url'])
                    ? (string) $row['url']
                    : "https://news.ycombinator.com/item?id={$id}";

                $publishedAt = ! empty($row['created_at'])
                    ? Carbon::parse($row['created_at'])
                    : now();

                $host = parse_url($url, PHP_URL_HOST) ?: 'news.ycombinator.com';

                return [
                    'external_id' => $id,
                    'source' => 'Hacker News API',
                    'source_key' => 'hn',
                    'title' => (string) $row['title'],
                    'excerpt' => "Diskusi & liputan teknologi dari {$host} ({$row['points']} poin di Hacker News).",
                    'url' => $url,
                    'image' => null,
                    'author' => (string) ($row['author'] ?? 'Hacker News'),
                    'published_at' => $publishedAt->toIso8601String(),
                    'published_date' => $publishedAt->format('d M Y'),
                    'tags' => ['Technology', 'Hacker News'],
                    'points' => (int) ($row['points'] ?? 0),
                ];
            })
            ->values()
            ->all();
    }
}
