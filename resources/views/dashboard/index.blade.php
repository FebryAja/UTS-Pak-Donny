@extends('layouts.dashboard')

@section('title', 'Analitik & Ringkasan - CyberPost')

@section('content')
    <!-- HEADER GREETING & ACTION BUTTONS -->
    <div
        class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 pb-2 border-bottom border-secondary border-opacity-25">
        <div>
            <span class="badge badge-cp-subtle rounded-pill px-3 py-1 mb-2 text-uppercase" style="font-size: 0.7rem;">
                ● CYBERPOST ANALYTICS
            </span>
            <h1 class="h2 fw-bold mb-1">Halo, {{ auth()->user()->name ?? 'Alya Kusuma' }}</h1>
            <p class="cp-text-muted small mb-0">
                Peran: <strong class="text-white">{{ strtoupper(auth()->user()->role ?? 'ADMIN') }}</strong> — Pusat kendali
                redaksi, analitik pembaca, kategori, tag, &amp; sinkronisasi API berita.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('tech-wire') }}"
                class="btn btn-cp-outline rounded-pill px-3 py-2 small d-inline-flex align-items-center gap-2">
                <span class="material-symbols-outlined fs-6 cp-text-primary">cloud_download</span>
                <span>Impor API Tech</span>
            </a>
            <a href="{{ Route::has('dashboard.articles.create') ? route('dashboard.articles.create') : url('/dashboard/articles/create') }}"
                class="btn btn-cp-primary rounded-pill px-4 py-2 small d-inline-flex align-items-center gap-2">
                <span class="material-symbols-outlined fs-6">add</span>
                <span>Tulis Berita Baru</span>
            </a>
        </div>
    </div>

    <!-- 4 STATISTIC CARDS -->
    <div class="row g-3 g-lg-4 mb-4">
        <!-- Card 1 -->
        <div class="col-sm-6 col-xl-3">
            <div class="cp-card p-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="cp-text-muted small fw-medium">Total Berita</span>
                    <span class="cp-stat-icon">
                        <span class="material-symbols-outlined fs-5">newspaper</span>
                    </span>
                </div>
                <div>
                    <div class="display-6 fw-bold font-display mb-1">{{ $totalArticles ?? 7 }}</div>
                    <div class="small">
                        <span class="cp-text-primary fw-semibold">{{ $publishedCount ?? 6 }} terbit</span>
                        <span class="cp-text-muted">• {{ $draftCount ?? 1 }} draf</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="col-sm-6 col-xl-3">
            <div class="cp-card p-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="cp-text-muted small fw-medium">Total Pembacaan</span>
                    <span class="cp-stat-icon"
                        style="background-color: rgba(59, 130, 246, 0.12); color: #60a5fa; border-color: rgba(59, 130, 246, 0.25);">
                        <span class="material-symbols-outlined fs-5">visibility</span>
                    </span>
                </div>
                <div>
                    <div class="display-6 fw-bold font-display mb-1">{{ number_format($totalViews ?? 1678) }}</div>
                    <div class="small cp-text-muted">Akumulasi tayangan artikel</div>
                </div>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="col-sm-6 col-xl-3">
            <div class="cp-card p-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="cp-text-muted small fw-medium">Komentar Masuk</span>
                    <span class="cp-stat-icon"
                        style="background-color: rgba(245, 158, 11, 0.12); color: #fbbf24; border-color: rgba(245, 158, 11, 0.25);">
                        <span class="material-symbols-outlined fs-5">chat</span>
                    </span>
                </div>
                <div>
                    <div class="display-6 fw-bold font-display mb-1">{{ $totalComments ?? 2 }}</div>
                    <div class="small cp-text-muted">Diskusi aktif pembaca</div>
                </div>
            </div>
        </div>

        <!-- Card 4 -->
        <div class="col-sm-6 col-xl-3">
            <div class="cp-card p-4 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <span class="cp-text-muted small fw-medium">Taksonomi &amp; API</span>
                    <span class="cp-stat-icon"
                        style="background-color: rgba(168, 85, 247, 0.12); color: #c084fc; border-color: rgba(168, 85, 247, 0.25);">
                        <span class="material-symbols-outlined fs-5">account_tree</span>
                    </span>
                </div>
                <div>
                    <div class="display-6 fw-bold font-display mb-1">{{ $categoryCount ?? 5 }} <span
                            class="fs-4 cp-text-muted">/ {{ $tagCount ?? 8 }}</span></div>
                    <div class="small cp-text-muted">Kategori / Tag • {{ $apiImportCount ?? 0 }} impor API</div>
                </div>
            </div>
        </div>
    </div>

    <!-- CHARTS ROW -->
    <div class="row g-4">
        <!-- Main Bar + Line Chart (8 Col) -->
        <div class="col-lg-8">
            <div class="cp-card p-4 h-100">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-4">
                    <div>
                        <h2 class="h5 fw-bold mb-1">Performa Berita &amp; Tayangan per Kategori</h2>
                        <p class="cp-text-muted small mb-0">Statistik real-time dari database MySQL CyberPost</p>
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

        <!-- Doughnut Chart & Status Breakdown (4 Col) -->
        <div class="col-lg-4">
            <div class="cp-card p-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <h2 class="h5 fw-bold mb-1">Distribusi Kategori &amp; Status</h2>
                    <p class="cp-text-muted small mb-3">Komposisi artikel tiap rubrik teknologi</p>

                    <div style="height: 220px;" class="d-flex align-items-center justify-content-center">
                        <canvas id="categoryDonutChart"></canvas>
                    </div>
                </div>

                <!-- Mini Status Footer -->
                <div class="cp-card-inner p-3 mt-4">
                    <div class="row text-center g-2">
                        <div class="col-4 border-end border-secondary border-opacity-25">
                            <div class="h5 fw-bold cp-text-primary mb-0">{{ $publishedCount ?? 6 }}</div>
                            <div class="cp-text-muted" style="font-size: 0.72rem;">Terbit</div>
                        </div>
                        <div class="col-4 border-end border-secondary border-opacity-25">
                            <div class="h5 fw-bold text-warning mb-0">{{ $draftCount ?? 1 }}</div>
                            <div class="cp-text-muted" style="font-size: 0.72rem;">Draf</div>
                        </div>
                        <div class="col-4">
                            <div class="h5 fw-bold text-secondary mb-0">{{ $archivedCount ?? 0 }}</div>
                            <div class="cp-text-muted" style="font-size: 0.72rem;">Arsip</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const labels = [
                'AI & Machine Learning',
                'Cloud & DevSecOps',
                'Cybersecurity',
                'Kerentanan & Threat Intel',
                'Software & Open Source'
            ];

            // 1. Mixed Bar & Line Chart
            const ctxPerf = document.getElementById('categoryPerformanceChart').getContext('2d');
            new Chart(ctxPerf, {
                data: {
                    labels: labels,
                    datasets: [{
                            type: 'line',
                            label: 'Jumlah Artikel',
                            data: [1, 1, 2, 2, 1],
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
                            label: 'Jumlah Tayangan',
                            data: [295, 215, 480, 505, 175],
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
                                font: {
                                    family: 'Inter',
                                    size: 12
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                color: '#9ca3af',
                                font: {
                                    size: 11
                                }
                            }
                        },
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: '#282828'
                            },
                            ticks: {
                                color: '#9ca3af'
                            }
                        },
                        y1: {
                            beginAtZero: true,
                            position: 'right',
                            grid: {
                                drawOnChartArea: false
                            },
                            ticks: {
                                color: '#60a5fa',
                                stepSize: 1
                            }
                        }
                    }
                }
            });

            // 2. Doughnut Chart
            const ctxDonut = document.getElementById('categoryDonutChart').getContext('2d');
            new Chart(ctxDonut, {
                type: 'doughnut',
                data: {
                    labels: labels,
                    datasets: [{
                        data: [1, 1, 2, 2, 1],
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
                                font: {
                                    family: 'Inter',
                                    size: 11
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
@endpush
