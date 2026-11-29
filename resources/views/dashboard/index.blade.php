@extends('layouts.dashboard')

@php
    $isEn = app()->getLocale() === 'en';
@endphp

@section('title', $isEn ? 'Analytics & Overview - CyberPost' : 'Analitik & Ringkasan - CyberPost')

@section('content')
    <!-- HEADER GREETING & ACTION BUTTONS -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 pb-2 border-bottom border-secondary border-opacity-25">
        <div>
            <span class="badge badge-cp-subtle rounded-pill px-3 py-1 mb-2 text-uppercase" style="font-size: 0.7rem;">
                ● CYBERPOST ANALYTICS
            </span>
            <h1 class="h2 fw-bold mb-1">{{ $isEn ? 'Hello' : 'Halo' }}, {{ auth()->user()->name ?? 'Alya Kusuma' }}</h1>
            <p class="cp-text-muted small mb-0">
                {{ $isEn ? 'Role:' : 'Peran:' }} <strong class="text-white">{{ strtoupper(auth()->user()->role ?? 'ADMIN') }}</strong> —
                {{ $isEn
                    ? 'Editorial control center, reader analytics, categories, tags, & API news synchronization.'
                    : 'Pusat kendali redaksi, analitik pembaca, kategori, tag, & sinkronisasi API berita.' }}
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('tech-wire') }}"
                class="btn btn-cp-outline cp-live-feed-cta rounded-pill px-3 py-2 small d-inline-flex align-items-center gap-2">
                <span class="material-symbols-outlined fs-6 cp-text-primary">cloud_download</span>
                <span>{{ __('Impor API Tech') }}</span>
            </a>
            <a href="{{ Route::has('dashboard.articles.create') ? route('dashboard.articles.create') : url('/dashboard/articles/create') }}"
                class="btn btn-cp-primary rounded-pill px-4 py-2 small d-inline-flex align-items-center gap-2">
                <span class="material-symbols-outlined fs-6">add</span>
                <span>{{ __('Tulis Berita Baru') }}</span>
            </a>
        </div>
    </div>

    <!-- 4 STATISTIC CARDS -->
    <div class="row g-3 g-lg-4 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="cp-card p-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="cp-text-muted small fw-medium">{{ $isEn ? 'Total Articles' : 'Total Berita' }}</span>
                    <span class="cp-stat-icon">
                        <span class="material-symbols-outlined fs-5">newspaper</span>
                    </span>
                </div>
                <div>
                    <div class="display-6 fw-bold font-display mb-1">{{ $stats['total_articles'] ?? 7 }}</div>
                    <div class="small">
                        <span class="cp-text-primary fw-semibold">{{ $stats['published_articles'] ?? 6 }} {{ $isEn ? 'published' : 'terbit' }}</span>
                        <span class="cp-text-muted">• {{ $stats['draft_articles'] ?? 1 }} {{ $isEn ? 'draft' : 'draf' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="cp-card p-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="cp-text-muted small fw-medium">{{ $isEn ? 'Total Views' : 'Total Pembacaan' }}</span>
                    <span class="cp-stat-icon"
                        style="background-color: rgba(59, 130, 246, 0.12); color: #60a5fa; border-color: rgba(59, 130, 246, 0.25);">
                        <span class="material-symbols-outlined fs-5">visibility</span>
                    </span>
                </div>
                <div>
                    <div class="display-6 fw-bold font-display mb-1">{{ number_format($stats['total_views'] ?? 1678) }}</div>
                    <div class="small cp-text-muted">{{ $isEn ? 'Accumulated article views' : 'Akumulasi tayangan artikel' }}</div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="cp-card p-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="cp-text-muted small fw-medium">{{ $isEn ? 'Incoming Comments' : 'Komentar Masuk' }}</span>
                    <span class="cp-stat-icon"
                        style="background-color: rgba(245, 158, 11, 0.12); color: #fbbf24; border-color: rgba(245, 158, 11, 0.25);">
                        <span class="material-symbols-outlined fs-5">chat</span>
                    </span>
                </div>
                <div>
                    <div class="display-6 fw-bold font-display mb-1">{{ $stats['total_comments'] ?? 2 }}</div>
                    <div class="small cp-text-muted">{{ $isEn ? 'Active reader discussions' : 'Diskusi aktif pembaca' }}</div>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="cp-card p-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="cp-text-muted small fw-medium">{{ $isEn ? 'Taxonomy & API' : 'Taksonomi & API' }}</span>
                    <span class="cp-stat-icon"
                        style="background-color: rgba(168, 85, 247, 0.12); color: #c084fc; border-color: rgba(168, 85, 247, 0.25);">
                        <span class="material-symbols-outlined fs-5">account_tree</span>
                    </span>
                </div>
                <div>
                    <div class="display-6 fw-bold font-display mb-1">{{ $stats['total_categories'] ?? 5 }} <span
                            class="fs-4 cp-text-muted">/ {{ $stats['total_tags'] ?? 8 }}</span></div>
                    <div class="small cp-text-muted">{{ $isEn ? 'Categories / Tags' : 'Kategori / Tag' }} • {{ $stats['api_articles'] ?? 0 }} {{ $isEn ? 'API imports' : 'impor API' }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- CHARTS ROW -->
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="cp-card p-4 h-100">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-4">
                    <div>
                        <h2 class="h5 fw-bold mb-1">{{ $isEn ? 'Article & View Performance by Category' : 'Performa Berita & Tayangan per Kategori' }}</h2>
                        <p class="cp-text-muted small mb-0">{{ $isEn ? 'Real-time statistics from CyberPost database' : 'Statistik real-time dari database MySQL CyberPost' }}</p>
                    </div>
                    <span class="badge badge-cp-subtle rounded-pill px-3 py-1 d-inline-flex align-items-center gap-1">
                        <span class="rounded-circle d-inline-block"
                            style="width: 6px; height: 6px; background-color: var(--cp-primary);"></span>
                        Live Data
                    </span>
                </div>

                <div style="height: 310px;">
                    <canvas id="categoryPerformanceChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="cp-card p-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <h2 class="h5 fw-bold mb-1">{{ $isEn ? 'Category & Status Distribution' : 'Distribusi Kategori & Status' }}</h2>
                    <p class="cp-text-muted small mb-3">{{ $isEn ? 'Article composition across tech topics' : 'Komposisi artikel tiap rubrik teknologi' }}</p>

                    <div style="height: 220px;" class="d-flex align-items-center justify-content-center">
                        <canvas id="categoryDonutChart"></canvas>
                    </div>
                </div>

                <div class="cp-card-inner p-3 mt-4">
                    <div class="row text-center g-2">
                        <div class="col-4 border-end border-secondary border-opacity-25">
                            <div class="h5 fw-bold cp-text-primary mb-0">{{ $stats['published_articles'] ?? 6 }}</div>
                            <div class="cp-text-muted" style="font-size: 0.72rem;">{{ $isEn ? 'Published' : 'Terbit' }}</div>
                        </div>
                        <div class="col-4 border-end border-secondary border-opacity-25">
                            <div class="h5 fw-bold text-warning mb-0">{{ $stats['draft_articles'] ?? 1 }}</div>
                            <div class="cp-text-muted" style="font-size: 0.72rem;">{{ $isEn ? 'Draft' : 'Draf' }}</div>
                        </div>
                        <div class="col-4">
                            <div class="h5 fw-bold text-secondary mb-0">0</div>
                            <div class="cp-text-muted" style="font-size: 0.72rem;">{{ $isEn ? 'Archived' : 'Arsip' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @php
        $chartLabels = $chartData['labels'] ?? ['AI & Machine Learning', 'Cloud & DevSecOps', 'Cybersecurity', 'Kerentanan & Threat Intel', 'Software & Open Source'];
        $chartArticleCounts = $chartData['articleCounts'] ?? [1, 1, 2, 2, 1];
        $chartViewCounts = $chartData['viewCounts'] ?? [295, 215, 480, 505, 175];
    @endphp
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const labels = @json($chartLabels);
            const articleCounts = @json($chartArticleCounts);
            const viewCounts = @json($chartViewCounts);

            const ctxPerf = document.getElementById('categoryPerformanceChart').getContext('2d');
            new Chart(ctxPerf, {
                data: {
                    labels: labels,
                    datasets: [{
                            type: 'line',
                            label: '{{ $isEn ? "Article Count" : "Jumlah Artikel" }}',
                            data: articleCounts,
                            borderColor: '#60a5fa',
                            backgroundColor: 'rgba(96, 165, 250, 0.15)',
                            borderWidth: 2.5,
                            pointBackgroundColor: '#60a5fa',
                            pointRadius: 4,
                            tension: 0.35,
                            yAxisID: 'y1'
                        },
                        {
                            type: 'bar',
                            label: '{{ $isEn ? "Total Views" : "Jumlah Tayangan" }}',
                            data: viewCounts,
                            backgroundColor: '#1DB954',
                            hoverBackgroundColor: '#53e076',
                            borderRadius: 6,
                            barPercentage: 0.55,
                            yAxisID: 'y'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            labels: {
                                color: '#B3B3B3',
                                font: { family: 'Inter', size: 12 }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { color: '#9ca3af', font: { size: 11 } }
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: '#282828' },
                            ticks: { color: '#9ca3af' }
                        },
                        y1: {
                            beginAtZero: true,
                            position: 'right',
                            grid: { drawOnChartArea: false },
                            ticks: { color: '#60a5fa', stepSize: 1 }
                        }
                    }
                }
            });

            const ctxDonut = document.getElementById('categoryDonutChart').getContext('2d');
            new Chart(ctxDonut, {
                type: 'doughnut',
                data: {
                    labels: labels,
                    datasets: [{
                        data: articleCounts,
                        backgroundColor: ['#1DB954', '#10b981', '#3b82f6', '#c026d3', '#f59e0b'],
                        borderColor: '#181818',
                        borderWidth: 3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '66%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: '#B3B3B3',
                                boxWidth: 10,
                                padding: 12,
                                font: { family: 'Inter', size: 11 }
                            }
                        }
                    }
                }
            });
        });
    </script>
@endpush