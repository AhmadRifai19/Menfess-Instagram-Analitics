@extends('layouts.app')

@section('title', 'Dashboard Menfess Sentiment')

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
<style>
    :root {
        --bg-main: #09090B;
        --surface: #111114;
        --border: #27272A;
        --text-main: #FAFAFA;
        --text-muted: #A1A1AA;
        --brand: #F97316;
    }

    body {
        background: var(--bg-main); font-family: 'Plus Jakarta Sans', Inter, sans-serif;
        color: var(--text-main);
    }

    .glass-panel {
        background: var(--surface);
        
        border: 1px solid var(--border);
        border-radius: 1rem;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.3);
    }

    .chart-container {
        position: relative;
        height: 300px;
        width: 100%;
    }

    .chart-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
    }

    @media (max-width: 768px) {
        .chart-grid {
            grid-template-columns: 1fr;
        }
    }

    .bar-bottom {
        position: sticky;
        bottom: 0;
        z-index: 50;
        margin-top: 2rem;
        padding: 1.5rem;
        background: linear-gradient(to bottom, transparent, rgba(15, 23, 42, 0.8));
        
        border-top: 1px solid var(--border);
    }

    .upload-zone {
        border: 2px dashed rgba(255, 255, 255, 0.15);
        border-radius: 1rem;
        padding: 2rem 1.5rem;
        text-align: center;
        transition: all 0.2s;
        background: rgba(255, 255, 255, 0.02);
        cursor: pointer;
    }

    .upload-zone:hover {
        border-color: var(--brand);
        background: rgba(249, 115, 22, 0.05);
    }

    .upload-zone .upload-icon {
        font-size: 2.5rem;
        margin-bottom: 0.75rem;
        display: block;
    }

    .upload-zone .upload-title {
        font-size: 1.125rem;
        font-weight: 600;
        margin-bottom: 0.25rem;
    }

    .upload-zone .upload-subtitle {
        font-size: 0.875rem;
        color: var(--text-muted);
    }

    .analysis-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        gap: 1rem;
    }

    .analysis-item:last-child {
        border-bottom: none;
    }

    .analysis-info strong {
        color: var(--text-main);
        font-size: 0.95rem;
    }

    .analysis-meta {
        font-size: 0.875rem;
        color: var(--text-muted);
    }

    .btn-action {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid var(--border);
        color: var(--text-main);
        padding: 0.5rem 0.75rem;
        border-radius: 0.5rem;
        font-size: 0.875rem;
        text-decoration: none;
        transition: all 0.2s;
    }

    .btn-action:hover {
        background: rgba(255, 255, 255, 0.1);
        border-color: var(--brand);
    }

    .btn-danger {
        background: rgba(244, 63, 94, 0.15);
        border-color: rgba(244, 63, 94, 0.3);
        color: #FB7185;
    }

    .btn-danger:hover {
        background: rgba(244, 63, 94, 0.25);
    }

    .empty-state {
        text-align: center;
        padding: 3rem 1rem;
        color: var(--text-muted);
    }

    .empty-icon {
        font-size: 3rem;
        margin-bottom: 1rem;
        display: block;
    }

    .empty-state h3 {
        font-size: 1.25rem;
        color: var(--text-main);
        margin: 0 0 0.5rem;
    }

    .alert {
        padding: 1rem;
        border-radius: 0.75rem;
        margin-bottom: 1rem;
        border: 1px solid transparent;
    }

    .alert-error {
        background: rgba(244, 63, 94, 0.1);
        border-color: rgba(244, 63, 94, 0.2);
        color: #FB7185;
    }

    .alert-success {
        background: rgba(16, 185, 129, 0.1);
        border-color: rgba(16, 185, 129, 0.2);
        color: #34D399;
    }

    header {
        background: rgba(9, 9, 11, 0.9);
        
        border-bottom: 1px solid var(--border);
        position: sticky;
        top: 0;
        z-index: 40;
    }

    .engine-status {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.875rem;
        color: var(--text-muted);
    }

    .engine-dot {
        width: 0.5rem;
        height: 0.5rem;
        background: var(--brand);
        border-radius: 50%;
        box-shadow: 0 0 8px var(--brand);
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }

    .btn {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.75rem 1.5rem;
        border-radius: 0.75rem;
        border: none;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        font-family: inherit;
        transition: all 0.2s;
    }

    .btn-primary {
        background: var(--brand);
        color: #fff;
        width: 100%;
    }

    .btn-primary:hover {
        background: #ea8531;
    }

    .text-muted { color: var(--text-muted); }
    .text-main { color: var(--text-main); }
    .font-bold { font-weight: 700; }
    .text-xl { font-size: 1.25rem; }
    .uppercase { text-transform: uppercase; }
    .tracking-wider { letter-spacing: 0.05em; }
    .min-w-0 { min-width: 0; }
    .flex-1 { flex: 1; }
    .flex-col { flex-direction: column; }
    .gap-6 { gap: 1.5rem; }
    .mb-6 { margin-bottom: 1.5rem; }
    .mb-8 { margin-bottom: 2rem; }
    .mt-6 { margin-top: 1.5rem; }
    .p-6 { padding: 1.5rem; }
    .px-4 { padding-left: 1rem; padding-right: 1rem; }
    .py-4 { padding-top: 1rem; padding-bottom: 1rem; }
    .pb-12 { padding-bottom: 3rem; }
</style>
@endpush

@section('content')
<!-- Header -->
<header class="mb-8">
    <div class="container px-4 py-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight">Menfess Sentiment Dashboard</h1>
                <p class="text-sm text-muted">Visualisasi analisis sentimen menfess Instagram hasil scraping.</p>
            </div>
            <div class="flex items-center gap-4">
                <div class="engine-status">
                    <span class="engine-dot"></span>
                    <span>Engine Ready</span>
                </div>
            </div>
        </div>
    </div>
</header>

<div class="container max-w-7xl mx-auto px-4 pb-20">

    @if($errors->any())
        <div class="alert alert-error max-w-4xl mx-auto mb-6">
            @foreach($errors->all() as $error)
                <div class="text-sm">{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error max-w-4xl mx-auto mb-6">
            <div class="text-sm">{{ session('error') }}</div>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success max-w-4xl mx-auto mb-6">
            <div class="text-sm">{{ session('success') }}</div>
        </div>
    @endif

    {/* ============================================
       BAGIAN ATAS: GRAFIK DAN VISUALISASI DATA
       ============================================ */}
    @if($analyses->isEmpty())
        <div class="glass-panel p-8 mb-8 empty-state">
            <span class="empty-icon">📊</span>
            <h3>Belum Ada Data</h3>
            <p class="text-sm">Belum ada analisis yang tersedia. Upload file dataset di bawah untuk memulai analisis sentimen.</p>
        </div>
    @else
        @php
            $latest = $analyses->first();
            $latestResult = $latest->result ?? [];
            $latestSummary = $latestResult['summary'] ?? [];
            $latestSentiment = $latestResult['sentiment'] ?? ['positive' => 0, 'neutral' => 0, 'negative' => 0];
            $latestTrend = $latestResult['sentiment_trend'] ?? [];
            $latestKeywords = $latestResult['top_keywords'] ?? [];
        @endphp

        {/* KPI Cards */}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="glass-panel p-6">
                <div class="text-xs text-muted uppercase tracking-wider mb-1">Total Teks Dianalisis</div>
                <div class="text-3xl font-bold text-main">{{ number_format($latestSummary['total_texts_analyzed'] ?? 0) }}</div>
            </div>

            <div class="glass-panel p-6">
                <div class="text-xs text-muted uppercase tracking-wider mb-1">Positif</div>
                <div class="text-3xl font-bold" style="color:#10B981;">{{ number_format($latestSentiment['positive'] ?? 0) }}</div>
            </div>

            <div class="glass-panel p-6">
                <div class="text-xs text-muted uppercase tracking-wider mb-1">Netral</div>
                <div class="text-3xl font-bold" style="color:#94A3B8;">{{ number_format($latestSentiment['neutral'] ?? 0) }}</div>
            </div>

            <div class="glass-panel p-6">
                <div class="text-xs text-muted uppercase tracking-wider mb-1">Negatif</div>
                <div class="text-3xl font-bold" style="color:#F43F5E;">{{ number_format($latestSentiment['negative'] ?? 0) }}</div>
            </div>
        </div>

        {/* Grafik Utama */}
        <div class="chart-grid mb-8">
            <div class="glass-panel p-6">
                <h2 class="text-lg font-semibold mb-4">Distribusi Sentimen</h2>
                <div class="chart-container">
                    <canvas id="chartSentiment"></canvas>
                </div>
            </div>

            <div class="glass-panel p-6">
                <h2 class="text-lg font-semibold mb-4">Tren Sentimen (per Hari)</h2>
                <div class="chart-container">
                    <canvas id="chartSentimentTrend"></canvas>
                </div>
            </div>
        </div>

        <div class="glass-panel p-6 mb-8">
            <h2 class="text-lg font-semibold mb-4">Top Keywords</h2>
            <div class="chart-container">
                <canvas id="chartKeywords"></canvas>
            </div>
        </div>

        {/* Riwayat Analisis */}
        <div class="glass-panel p-6 mb-8">
            <h2 class="text-lg font-semibold mb-4">📁 Riwayat Analisis</h2>
            @if($analyses->isEmpty())
                <div class="empty-state">
                    <span class="empty-icon">📊</span>
                    <h3>Belum Ada Analisis</h3>
                    <p class="text-sm">Upload file dataset pertama Anda untuk memulai.</p>
                </div>
            @else
                @foreach($analyses as $a)
                    <div class="analysis-item">
                        <div class="flex-1 min-w-0">
                            <div>
                                <strong class="block truncate">{{ $a->dataset_name }}</strong>
                                <div class="analysis-meta">
                                    {{ $a->total_posts }} post · {{ $a->total_comments }} komentar · {{ $a->created_at->diffForHumans() }}
                                </div>
                            </div>
                        </div>
                        <div class="analysis-actions">
                            <a href="{{ route('dashboard.show', $a) }}" class="btn-action">Lihat Detail</a>
                            <form action="{{ route('dashboard.destroy', $a) }}" method="POST" onsubmit="return confirm('Hapus analisis ini?')" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-action btn-danger">✕</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    @endif

    {/* ============================================
       BAR BAWAH: TOMBOL TAMBAH DATA BARU
       ============================================ */}
    <div class="bar-bottom">
        <div class="container max-w-7xl mx-auto px-4">
            <div class="glass-panel p-6">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h3 class="text-lg font-semibold text-main">Tambah Data Baru</h3>
                        <p class="text-sm text-muted">Upload file JSON/CSV hasil scraping Apify untuk dianalisis oleh Rust Engine.</p>
                    </div>
                    <form action="{{ route('dashboard.process') }}" method="POST" enctype="multipart/form-data" class="flex flex-col md:flex-row gap-3 w-full md:w-auto">
                        @csrf
                        <div class="relative flex-1">
                            <input type="file" name="dataset" class="hidden" accept=".json,.csv" required id="fileInput">
                            <div class="absolute inset-0 flex items-center pointer-events-none">
                                <input type="text" readonly class="w-full bg-white/5 border border-brand/30 rounded-lg px-4 py-2 text-sm text-muted placeholder:text-muted" placeholder="Pilih file dataset...">
                            </div>
                        </div>
                        <button type="button" onclick="document.getElementById('fileInput').click()" class="btn btn-primary whitespace-nowrap">
                            📁 Pilih File
                        </button>
                        <button type="submit" class="btn btn-primary whitespace-nowrap hidden" id="submitBtn">⚡ Proses Sekarang</button>
                        <script>
                            document.getElementById('fileInput').addEventListener('change', function() {
                                if (this.files.length > 0) {
                                    document.getElementById('submitBtn').classList.remove('hidden');
                                }
                            });
                        </script>
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Sentiment Donut Chart
    const sentCtx = document.getElementById('chartSentiment').getContext('2d');
    new Chart(sentCtx, {
        type: 'doughnut',
        data: {
            labels: ['Positif', 'Netral', 'Negatif'],
            datasets: [{
                data: [
                    {{ $latestSentiment['positive'] ?? 0 }},
                    {{ $latestSentiment['neutral'] ?? 0 }},
                    {{ $latestSentiment['negative'] ?? 0 }},
                ],
                backgroundColor: ['#10B981', '#94A3B8', '#F43F5E'],
                borderWidth: 0,
                hoverOffset: 4,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '70%',
            plugins: {
                legend: { position: 'bottom', labels: { color: '#94A3B8', font: { size: 12 } } },
                title: {
                    display: true,
                    text: 'Total: {{ ($latestSentiment['positive'] ?? 0) + ($latestSentiment['neutral'] ?? 0) + ($latestSentiment['negative'] ?? 0) }} teks',
                    color: '#F8FAFC', font: { size: 14, weight: '600' }
                }
            }
        }
    });

    // Sentiment Trend Line Chart
    const trendCtx = document.getElementById('chartSentimentTrend').getContext('2d');
    new Chart(trendCtx, {
        type: 'line',
        data: {
            labels: @json($latestTrend ? collect($latestTrend)->pluck('date') : []),
            datasets: [
                {
                    label: 'Positif', data: @json($latestTrend ? collect($latestTrend)->pluck('positive') : []),
                    borderColor: '#10B981', backgroundColor: 'rgba(16, 185, 129, 0.1)', fill: true, tension: 0.3, pointRadius: 0,
                },
                {
                    label: 'Netral', data: @json($latestTrend ? collect($latestTrend)->pluck('neutral') : []),
                    borderColor: '#94A3B8', backgroundColor: 'rgba(148, 163, 184, 0.1)', fill: true, tension: 0.3, pointRadius: 0,
                },
                {
                    label: 'Negatif', data: @json($latestTrend ? collect($latestTrend)->pluck('negative') : []),
                    borderColor: '#F43F5E', backgroundColor: 'rgba(244, 63, 94, 0.1)', fill: true, tension: 0.3, pointRadius: 0,
                }
            ]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { position: 'top', labels: { color: '#94A3B8', font: { size: 11 } } } },
            scales: {
                x: { ticks: { color: '#94A3B8', font: { size: 10 } }, grid: { color: 'rgba(255,255,255,0.05)' } },
                y: { beginAtZero: true, ticks: { color: '#94A3B8', font: { size: 10 } }, grid: { color: 'rgba(255,255,255,0.05)' } }
            }
        }
    });

    // Top Keywords Bar Chart
    const kwCtx = document.getElementById('chartKeywords').getContext('2d');
    new Chart(kwCtx, {
        type: 'bar',
        data: {
            labels: @json($latestKeywords ? collect($latestKeywords)->pluck('word') : []),
            datasets: [{
                label: 'Count', data: @json($latestKeywords ? collect($latestKeywords)->pluck('count') : []),
                backgroundColor: '#F97316', borderRadius: 4,
            }]
        },
        options: {
            indexAxis: 'y', responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { beginAtZero: true, ticks: { color: '#94A3B8', font: { size: 10 } }, grid: { color: 'rgba(255,255,255,0.05)' } },
                y: { ticks: { color: '#94A3B8', font: { size: 10 } }, grid: { color: 'rgba(255,255,255,0.05)' } }
            }
        }
    });
</script>
@endpush

@endsection