@extends('layouts.app')

@section('title', 'Detail Analisis — {{ $analysis->dataset_name }}')

@push('styles')
<style>
    :root {
        --bg-main: #0B0F19;
        --surface: rgba(17, 24, 39, 0.7);
        --border: rgba(255, 255, 255, 0.08);
        --text-main: #F8FAFC;
        --text-muted: #94A3B8;
        --brand: #F97316;
        --sentiment-pos: #10B981;
        --sentiment-neu: #94A3B8;
        --sentiment-neg: #F43F5E;
    }

    body {
        background: var(--bg-main);
        color: var(--text-main);
    }

    .glass-panel {
        background: var(--surface);
        backdrop-filter: blur(12px);
        border: 1px solid var(--border);
        border-radius: 1.5rem;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.3);
    }

    .kpi-card {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .kpi-value {
        font-size: 2rem;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
        line-height: 1;
    }

    .kpi-label {
        font-size: 0.875rem;
        color: var(--text-muted);
    }

    .sentiment-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.35rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.875rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .sentiment-pos { background: rgba(16, 185, 129, 0.15); color: #34D399; }
    .sentiment-neu { background: rgba(148, 163, 184, 0.15); color: #CBD5E1; }
    .sentiment-neg { background: rgba(244, 63, 94, 0.15); color: #FB7185; }

    .sentiment-dot {
        width: 0.5rem;
        height: 0.5rem;
        border-radius: 50%;
    }

    .text-card {
        border-left: 4px solid transparent;
        padding: 1rem;
        margin-bottom: 1rem;
        border-radius: 0 0.75rem 0.75rem 0;
        background: rgba(255, 255, 255, 0.03);
    }

    .text-card-pos { border-left-color: var(--sentiment-pos); }
    .text-card-neg { border-left-color: var(--sentiment-neg); }

    .text-score {
        font-size: 0.875rem;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
    }

    .text-score-pos { color: var(--sentiment-pos); }
    .text-score-neg { color: var(--sentiment-neg); }

    .chart-container {
        position: relative;
        height: 280px;
        width: 100%;
    }

    .empty-state {
        text-align: center;
        padding: 4rem 1rem;
        color: var(--text-muted);
    }

    .upload-zone {
        border: 2px dashed rgba(255, 255, 255, 0.15);
        border-radius: 1rem;
        padding: 2rem;
        text-align: center;
        transition: all 0.2s;
        background: rgba(255, 255, 255, 0.02);
    }

    .upload-zone:hover {
        border-color: var(--brand);
        background: rgba(249, 115, 22, 0.05);
    }

    .loading-spinner {
        display: inline-block;
        width: 1.25rem;
        height: 1.25rem;
        border: 0.25rem solid rgba(255, 255, 255, 0.1);
        border-top-color: var(--brand);
        border-radius: 50%;
        animation: spin 0.8s linear infinite;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    header {
        background: rgba(15, 23, 42, 0.6);
        backdrop-filter: blur(12px);
        border-bottom: 1px solid var(--border);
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
        background: var(--sentiment-pos);
        border-radius: 50%;
        box-shadow: 0 0 8px var(--sentiment-pos);
    }
</style>
@endpush

@section('content')
<!-- Header -->
<header class="mb-8">
    <div class="container px-4 py-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight">Menfess Sentiment Engine</h1>
                <p class="text-sm text-muted">Analisis sentimen dataset menfess Instagram dengan Rust Engine</p>
            </div>
            <div class="flex items-center gap-4">
                <div class="engine-status">
                    <span class="engine-dot"></span>
                    <span>Engine Ready</span>
                </div>
                <a href="{{ route('dashboard') }}" class="btn px-4 py-2" style="background:var(--brand);color:#fff;">
                    ← Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
</header>

@if(session('success'))
    <div class="container max-w-4xl mx-auto mb-6">
        <div class="glass-panel p-4">
            <div class="flex items-center gap-3">
                <span class="text-sm font-semibold text-green-400">✓</span>
                <span class="text-sm">{{ session('success') }}</span>
            </div>
        </div>
    </div>
@endif

<div class="container max-w-7xl mx-auto px-4 pb-12">

    {{-- Baris 1 — KPI Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="glass-panel p-6 kpi-card">
            <span class="kpi-label">Total Teks Dianalisis</span>
            <span class="kpi-value">{{ number_format($summary['total_texts_analyzed'] ?? 0) }}</span>
        </div>

        <div class="glass-panel p-6 kpi-card">
            <span class="kpi-label">Sentimen Dominan</span>
            <div class="flex items-center gap-3">
                <span class="sentiment-badge {{ $dominantSentimentClass }}">
                    <span class="sentiment-dot" style="background:{{ $dominantSentimentColor }}"></span>
                    {{ ucfirst($dominantSentiment) }}
                </span>
            </div>
        </div>

        <div class="glass-panel p-6 kpi-card">
            <span class="kpi-label">Komentar Negatif</span>
            <span class="kpi-value text-red-400">{{ number_format($summary['negative'] ?? $sentiment['negative'] ?? 0) }}</span>
        </div>

        <div class="glass-panel p-6 kpi-card">
            <span class="kpi-label">Rust Execution Time</span>
            <span class="kpi-value" style="color:var(--brand);">{{ $executionTimeMs }} ms</span>
        </div>
    </div>

    {{-- Baris 2 — Visualisasi Utama --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-8">
        <div class="lg:col-span-4 glass-panel p-6">
            <h2 class="text-lg font-semibold mb-4">Distribusi Sentimen</h2>
            <div class="chart-container">
                <canvas id="chartSentiment"></canvas>
            </div>
        </div>

        <div class="lg:col-span-8 glass-panel p-6">
            <h2 class="text-lg font-semibold mb-4">Tren Sentimen (per Hari)</h2>
            <div class="chart-container">
                <canvas id="chartSentimentTrend"></canvas>
            </div>
        </div>
    </div>

    {{-- Baris 3 — Daftar Sorotan --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="glass-panel p-6">
            <h2 class="text-lg font-semibold mb-4" style="color:var(--sentiment-pos);">Top 5 Paling Positif</h2>
            @if($topPositiveTexts->isEmpty())
                <div class="empty-state text-start p-4">
                    <p class="text-sm text-muted">Tidak ada teks positif yang terdeteksi.</p>
                </div>
            @else
                @foreach($topPositiveTexts as $text)
                    <div class="text-card text-card-pos">
                        <div class="flex justify-between items-start mb-1">
                            <p class="text-sm text-main">{{ $text['text'] }}</p>
                            <span class="text-score text-score-pos">+{{ $text['score'] }}</span>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>

        <div class="glass-panel p-6">
            <h2 class="text-lg font-semibold mb-4" style="color:var(--sentiment-neg);">Top 5 Paling Negatif</h2>
            @if($topNegativeTexts->isEmpty())
                <div class="empty-state text-start p-4">
                    <p class="text-sm text-muted">Tidak ada teks negatif yang terdeteksi.</p>
                </div>
            @else
                @foreach($topNegativeTexts as $text)
                    <div class="text-card text-card-neg">
                        <div class="flex justify-between items-start mb-1">
                            <p class="text-sm text-main">{{ $text['text'] }}</p>
                            <span class="text-score text-score-neg">{{ $text['score'] }}</span>
                        </div>
                    </div>
                @endforeach
            @endif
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
                    {{ $sentiment['positive'] ?? 0 }},
                    {{ $sentiment['neutral'] ?? 0 }},
                    {{ $sentiment['negative'] ?? 0 }},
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
                legend: {
                    position: 'bottom',
                    labels: { color: '#94A3B8', font: { size: 12 } }
                },
                title: {
                    display: true,
                    text: 'Total: {{ $sentiment['positive'] + $sentiment['neutral'] + $sentiment['negative'] }} teks',
                    color: '#F8FAFC',
                    font: { size: 14, weight: '600' }
                }
            }
        }
    });

    // Sentiment Trend Line Chart
    const trendCtx = document.getElementById('chartSentimentTrend').getContext('2d');
    new Chart(trendCtx, {
        type: 'line',
        data: {
            labels: @json($sentimentTrend->pluck('date')),
            datasets: [
                {
                    label: 'Positif',
                    data: @json($sentimentTrend->pluck('positive')),
                    borderColor: '#10B981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    fill: true,
                    tension: 0.3,
                    pointRadius: 0,
                },
                {
                    label: 'Netral',
                    data: @json($sentimentTrend->pluck('neutral')),
                    borderColor: '#94A3B8',
                    backgroundColor: 'rgba(148, 163, 184, 0.1)',
                    fill: true,
                    tension: 0.3,
                    pointRadius: 0,
                },
                {
                    label: 'Negatif',
                    data: @json($sentimentTrend->pluck('negative')),
                    borderColor: '#F43F5E',
                    backgroundColor: 'rgba(244, 63, 94, 0.1)',
                    fill: true,
                    tension: 0.3,
                    pointRadius: 0,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: { color: '#94A3B8', font: { size: 11 } }
                }
            },
            scales: {
                x: {
                    ticks: { color: '#94A3B8', font: { size: 10 } },
                    grid: { color: 'rgba(255,255,255,0.05)' }
                },
                y: {
                    beginAtZero: true,
                    ticks: { color: '#94A3B8', font: { size: 10 } },
                    grid: { color: 'rgba(255,255,255,0.05)' }
                }
            }
        }
    });
</script>
@endpush

<?php
$sentimentData = $sentiment ?? ['positive' => 0, 'neutral' => 0, 'negative' => 0];
$total = ($sentimentData['positive'] ?? 0) + ($sentimentData['neutral'] ?? 0) + ($sentimentData['negative'] ?? 0);
$dominantSentiment = 'neutral';
$dominantSentimentClass = 'sentiment-neu';
$dominantSentimentColor = '#94A3B8';
if (($sentimentData['positive'] ?? 0) > ($sentimentData['negative'] ?? 0) && ($sentimentData['positive'] ?? 0) >= ($sentimentData['neutral'] ?? 0)) {
    $dominantSentiment = 'positive';
    $dominantSentimentClass = 'sentiment-pos';
    $dominantSentimentColor = '#10B981';
} elseif (($sentimentData['negative'] ?? 0) > ($sentimentData['positive'] ?? 0) && ($sentimentData['negative'] ?? 0) >= ($sentimentData['neutral'] ?? 0)) {
    $dominantSentiment = 'negative';
    $dominantSentimentClass = 'sentiment-neg';
    $dominantSentimentColor = '#F43F5E';
}
?>
@endsection