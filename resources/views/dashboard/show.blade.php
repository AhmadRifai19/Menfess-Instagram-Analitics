@extends('layouts.app')

@section('title', 'Detail Analisis — ' . $analysis->dataset_name)

@section('content')
<div class="page-header">
    <div>
        <h1>📊 Detail Analisis</h1>
        <p>{{ $analysis->dataset_name }} · diproses {{ $analysis->created_at->diffForHumans() }}</p>
    </div>
    <a href="{{ route('dashboard') }}" class="btn" style="background:#475569;color:#fff;">← Kembali ke Dashboard</a>
</div>

@if($errors->any())
    <div class="alert alert-error">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-error">{{ session('error') }}</div>
@endif

<div class="dashboard-grid">
    <div class="panel flex-1" style="min-width:400px;">
        <h2>📈 Ringkasan</h2>
        <div class="grid-2" style="margin-top:1rem;">
            <div style="text-align:center;">
                <div class="text-muted" style="font-size:0.8rem;">Total Post</div>
                <div style="font-size:1.75rem;font-weight:800;">{{ number_format($summary['total_posts'] ?? 0) }}</div>
            </div>
            <div style="text-align:center;">
                <div class="text-muted" style="font-size:0.8rem;">Komentar</div>
                <div style="font-size:1.75rem;font-weight:800;">{{ number_format($summary['total_comments'] ?? 0) }}</div>
            </div>
            <div style="text-align:center;">
                <div class="text-muted" style="font-size:0.8rem;">Total Likes</div>
                <div style="font-size:1.75rem;font-weight:800;">{{ number_format($summary['total_likes'] ?? 0) }}</div>
            </div>
            <div style="text-align:center;">
                <div class="text-muted" style="font-size:0.8rem;">Engagement Rate</div>
                <div style="font-size:1.75rem;font-weight:800;">{{ number_format($summary['avg_engagement_rate'] ?? 0, 2) }}%</div>
            </div>
            <div style="text-align:center;">
                <div class="text-muted" style="font-size:0.8rem;">Spam Detected</div>
                <div style="font-size:1.75rem;font-weight:800;color:#dc2626;">{{ number_format($summary['spam_comments_count'] ?? 0) }}</div>
            </div>
            <div style="text-align:center;">
                <div class="text-muted" style="font-size:0.8rem;">Waktu Proses</div>
                <div style="font-size:1.75rem;font-weight:800;">{{ $analysis->execution_time_ms ?? 0 }} ms</div>
            </div>
        </div>
    </div>

    <div class="panel flex-1" style="min-width:400px;">
        <h2>🔤 Top Keywords</h2>
        <canvas id="chartKeywords" width="400" height="300"></canvas>
    </div>

    <div class="panel flex-1" style="min-width:400px;">
        <h2>🕒 Peak Hours (WIB)</h2>
        <canvas id="chartPeakHours" width="400" height="300"></canvas>
    </div>

    <div class="panel flex-1" style="min-width:400px;">
        <h2>😊 Sentiment Analysis</h2>
        <canvas id="chartSentiment" width="400" height="300"></canvas>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Top Keywords — Bar Chart
    const keywordsCtx = document.getElementById('chartKeywords').getContext('2d');
    new Chart(keywordsCtx, {
        type: 'bar',
        data: {
            labels: @json($topKeywords->pluck('word')),
            datasets: [{
                label: 'Jumlah Muncul',
                data: @json($topKeywords->pluck('count')),
                backgroundColor: '#2563eb',
                borderRadius: 4,
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                x: { beginAtZero: true, title: { display: true, text: 'Count' } },
                y: { title: { display: true, text: 'Keyword' } }
            }
        }
    });

    // Peak Hours — Line Chart
    const peakCtx = document.getElementById('chartPeakHours').getContext('2d');
    new Chart(peakCtx, {
        type: 'line',
        data: {
            labels: @json($peakHours->pluck('hour')->map(fn($h) => $h . ':00')),
            datasets: [{
                label: 'Post per Jam',
                data: @json($peakHours->pluck('post_count')),
                borderColor: '#2563eb',
                backgroundColor: 'rgba(37,99,235,0.1)',
                fill: true,
                tension: 0.3,
                pointRadius: 3,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                x: { title: { display: true, text: 'Jam (WIB)' } },
                y: { beginAtZero: true, title: { display: true, text: 'Jumlah Post' } }
            }
        }
    });

    // Sentiment — Doughnut Chart
    const sentCtx = document.getElementById('chartSentiment').getContext('2d');
    new Chart(sentCtx, {
        type: 'doughnut',
        data: {
            labels: ['Positif', 'Netral', 'Negatif'],
            datasets: [{
                data: [
                    @json($sentiment['positive'] ?? 0),
                    @json($sentiment['neutral'] ?? 0),
                    @json($sentiment['negative'] ?? 0),
                ],
                backgroundColor: ['#10b981', '#f59e0b', '#ef4444'],
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position: 'bottom' },
                title: { display: true, text: 'Distribusi Sentimen Komentar' }
            }
        }
    });
</script>

<style>
    .dashboard-grid { display: flex; gap: 1.25rem; align-items: flex-start; flex-wrap: wrap; }
    .panel { background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 1.25rem 1.5rem; }
    .panel h2 { font-size: 1.05rem; font-weight: 700; margin: 0 0 0.5rem; }
    .grid-2 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; }
    @media (max-width: 640px) { .grid-2 { grid-template-columns: 1fr; } }
</style>
@endsection