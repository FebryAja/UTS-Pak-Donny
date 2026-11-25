@extends('layouts.dashboard')

@section('title', 'Analitik & Ringkasan')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <span class="badge rounded-pill cp-hero-badge px-3 py-1 mb-2">CYBERPOST ANALYTICS</span>
            <h1 class="h4 fw-bold text-white mb-1">Halo, {{ Auth::user()->name }}</h1>
            <p class="text-secondary small mb-0">
                Peran: <strong class="text-uppercase text-white">{{ Auth::user()->role }}</strong>
                @if (Auth::user()->isAdmin())
                    &mdash; Pusat kendali redaksi, analitik pembaca, kategori, tag, &amp; sinkronisasi API berita.
                @else
                    &mdash; Kelola tulisan teknologi dan pantau statistik pembacaan artikel Anda.
                @endif
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            @can('sync-api-news')
                <a href="{{ route('dashboard.api-news.index') }}" class="btn btn-spotify-outline btn-sm px-3">
                    <i class="bi bi-cloud-download me-1"></i>Impor API Tech
                </a>
            @endcan
            <a href="{{ route('dashboard.articles.create') }}" class="btn btn-spotify btn-sm px-3">
                <i class="bi bi-plus-lg me-1"></i>Tulis Berita Baru
            </a>
        </div>
    </div>

    {{-- Stat Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="cp-stat-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="text-secondary small fw-semibold">Total Berita</span>
                    <span class="cp-stat-icon" style="background: rgba(29,185,84,0.16); color: var(--cp-green);">
                        <i class="bi bi-newspaper"></i>
                    </span>
                </div>
                <div class="fs-2 fw-extrabold text-white">{{ $stats['total_articles'] }}</div>
                <div class="small text-secondary">
                    <span class="text-success fw-semibold">{{ $stats['published_articles'] }} terbit</span> &bull; {{ $stats['draft_articles'] }} draf
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="cp-stat-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="text-secondary small fw-semibold">Total Pembacaan</span>
                    <span class="cp-stat-icon" style="background: rgba(46,119,208,0.16); color: #60a5fa;">
                        <i class="bi bi-eye-fill"></i>
                    </span>
                </div>
                <div class="fs-2 fw-extrabold text-white">{{ number_format($stats['total_views']) }}</div>
                <div class="small text-secondary">Akumulasi tayangan artikel</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="cp-stat-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="text-secondary small fw-semibold">Komentar Masuk</span>
                    <span class="cp-stat-icon" style="background: rgba(245,155,35,0.16); color: #fbbf24;">
                        <i class="bi bi-chat-dots-fill"></i>
                    </span>
                </div>
                <div class="fs-2 fw-extrabold text-white">{{ $stats['total_comments'] }}</div>
                <div class="small text-secondary">Diskusi aktif pembaca</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="cp-stat-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <span class="text-secondary small fw-semibold">Taksonomi &amp; API</span>
                    <span class="cp-stat-icon" style="background: rgba(175,40,150,0.18); color: #e879f9;">
                        <i class="bi bi-diagram-3-fill"></i>
                    </span>
                </div>
                <div class="fs-2 fw-extrabold text-white">{{ $stats['total_categories'] }} / {{ $stats['total_tags'] }}</div>
                <div class="small text-secondary">Kategori / Tag &bull; {{ $stats['api_articles'] }} impor API</div>
            </div>
        </div>
    </div>

    {{-- Interactive Analytics Charts (Chart.js) --}}
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="cp-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h2 class="h6 fw-bold text-white mb-0">Performa Berita &amp; Tayangan per Kategori</h2>
                        <span class="small text-secondary">Statistik real-time dari database MySQL CyberPost</span>
                    </div>
                    <span class="badge rounded-pill cp-badge-category">Live Data</span>
                </div>
                <div style="height: 280px;">
                    <canvas id="categoryPerformanceChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="cp-card p-4 h-100 d-flex flex-column">
                <div class="mb-3">
                    <h2 class="h6 fw-bold text-white mb-0">Distribusi Kategori &amp; Status</h2>
                    <span class="small text-secondary">Komposisi artikel tiap rubrik teknologi</span>
                </div>
                <div class="flex-grow-1 d-flex align-items-center justify-content-center" style="max-height: 240px;">
                    <canvas id="categoryShareChart"></canvas>
                </div>
                <div class="mt-3 pt-3 border-top border-secondary-subtle d-flex justify-content-around text-center small">
                    <div>
                        <div class="fw-bold text-white">{{ $stats['published_articles'] }}</div>
                        <div class="text-secondary">Published</div>
                    </div>
                    <div>
                        <div class="fw-bold text-white">{{ $stats['draft_articles'] }}</div>
                        <div class="text-secondary">Draft</div>
                    </div>
                    <div>
                        <div class="fw-bold text-white">{{ $stats['api_articles'] }}</div>
                        <div class="text-secondary">Impor API</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Top Articles --}}
        <div class="col-lg-4">
            <div class="cp-card h-100 overflow-hidden">
                <div class="p-3 border-bottom border-secondary-subtle fw-bold text-white">
                    <i class="bi bi-trophy me-2" style="color: var(--cp-green);"></i>Artikel Paling Banyak Dibaca
                </div>
                <div class="list-group list-group-flush">
                    @forelse ($topArticles as $idx => $top)
                        <a href="{{ route('dashboard.articles.show', $top) }}" class="list-group-item list-group-item-action py-3">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <div class="d-flex gap-2">
                                    <span class="fw-bold" style="color: var(--cp-green);">{{ $idx + 1 }}.</span>
                                    <div>
                                        <div class="small fw-semibold text-white">{{ Str::limit($top->title, 48) }}</div>
                                        <div class="text-secondary" style="font-size: 0.75rem;">{{ $top->category->name }}</div>
                                    </div>
                                </div>
                                <span class="badge rounded-pill bg-secondary bg-opacity-25 text-white">{{ number_format($top->views) }}</span>
                            </div>
                        </a>
                    @empty
                        <div class="p-4 text-center text-secondary small">Belum ada data tayangan.</div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Recent Articles --}}
        <div class="col-lg-4">
            <div class="cp-card h-100 overflow-hidden">
                <div class="p-3 border-bottom border-secondary-subtle d-flex justify-content-between align-items-center">
                    <span class="fw-bold text-white"><i class="bi bi-clock-history me-2" style="color: var(--cp-green);"></i>Berita Terbaru</span>
                    <a href="{{ route('dashboard.articles.index') }}" class="small text-decoration-none">Semua</a>
                </div>
                <div class="list-group list-group-flush">
                    @forelse ($recentArticles as $article)
                        <div class="list-group-item py-3 d-flex justify-content-between align-items-center gap-2">
                            <div>
                                <div class="small fw-semibold text-white">{{ Str::limit($article->title, 42) }}</div>
                                <div class="text-secondary" style="font-size: 0.75rem;">
                                    {{ $article->category->name }} &bull;
                                    <span class="{{ $article->status === 'published' ? 'text-success' : 'text-warning' }}">{{ $article->status }}</span>
                                </div>
                            </div>
                            <a href="{{ route('dashboard.articles.edit', $article) }}" class="btn btn-spotify-outline btn-sm px-2 py-1">Edit</a>
                        </div>
                    @empty
                        <div class="p-4 text-center text-secondary small">Belum ada berita.</div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Recent Comments --}}
        <div class="col-lg-4">
            <div class="cp-card h-100 overflow-hidden">
                <div class="p-3 border-bottom border-secondary-subtle d-flex justify-content-between align-items-center">
                    <span class="fw-bold text-white"><i class="bi bi-chat-dots me-2" style="color: var(--cp-green);"></i>Komentar Terbaru</span>
                    <a href="{{ route('dashboard.comments.index') }}" class="small text-decoration-none">Moderasi</a>
                </div>
                <div class="list-group list-group-flush">
                    @forelse ($recentComments as $comment)
                        <div class="list-group-item py-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-semibold small text-white">{{ $comment->author_name }}</span>
                                <span class="badge rounded-pill {{ $comment->is_approved ? 'cp-badge-category' : 'bg-warning bg-opacity-25 text-warning' }}">
                                    {{ $comment->is_approved ? 'Tampil' : 'Hidden' }}
                                </span>
                            </div>
                            <p class="small text-secondary mb-1">{{ Str::limit($comment->body, 70) }}</p>
                            <div class="text-secondary" style="font-size: 0.74rem;">
                                {{ Str::limit($comment->article->title ?? '-', 38) }}
                            </div>
                        </div>
                    @empty
                        <div class="p-4 text-center text-secondary small">Belum ada komentar masuk.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const labels = @json($chartData['labels']);
            const articleCounts = @json($chartData['articleCounts']);
            const viewCounts = @json($chartData['viewCounts']);

            const perfCtx = document.getElementById('categoryPerformanceChart');
            if (perfCtx) {
                new Chart(perfCtx, {
                    type: 'bar',
                    data: {
                        labels,
                        datasets: [
                            {
                                label: 'Jumlah Tayangan',
                                data: viewCounts,
                                backgroundColor: 'rgba(29, 185, 84, 0.8)',
                                borderColor: '#1ed760',
                                borderWidth: 1,
                                borderRadius: 8,
                                yAxisID: 'y',
                            },
                            {
                                label: 'Jumlah Artikel',
                                data: articleCounts,
                                type: 'line',
                                borderColor: '#60a5fa',
                                backgroundColor: 'rgba(96, 165, 250, 0.2)',
                                borderWidth: 3,
                                tension: 0.35,
                                pointBackgroundColor: '#60a5fa',
                                yAxisID: 'y1',
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                labels: { color: '#b3b3b3' }
                            }
                        },
                        scales: {
                            x: {
                                ticks: { color: '#b3b3b3' },
                                grid: { color: 'rgba(255,255,255,0.06)' }
                            },
                            y: {
                                position: 'left',
                                beginAtZero: true,
                                ticks: { color: '#b3b3b3' },
                                grid: { color: 'rgba(255,255,255,0.06)' }
                            },
                            y1: {
                                position: 'right',
                                beginAtZero: true,
                                ticks: { color: '#60a5fa', stepSize: 1 },
                                grid: { drawOnChartArea: false }
                            }
                        }
                    }
                });
            }

            const shareCtx = document.getElementById('categoryShareChart');
            if (shareCtx) {
                new Chart(shareCtx, {
                    type: 'doughnut',
                    data: {
                        labels,
                        datasets: [{
                            data: articleCounts,
                            backgroundColor: ['#1DB954', '#1ED760', '#2E77D0', '#AF2896', '#F59B23'],
                            borderColor: '#181818',
                            borderWidth: 3
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '64%',
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    color: '#b3b3b3',
                                    boxWidth: 12,
                                    padding: 12
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>
@endpush
