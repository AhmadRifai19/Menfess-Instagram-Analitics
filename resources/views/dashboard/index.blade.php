@extends('layouts.app')

@section('title', 'Dashboard Menfess Sentiment')

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
<style>
    :root {
        --bg: #09090B;
        --surface: #111114;
        --surface-hover: #18181B;
        --border: #27272A;
        --text: #FAFAFA;
        --muted: #A1A1AA;
        --brand: #F97316;
        --pos: #34D399;
        --neu: #CBD5E1;
        --neg: #FB7185;
    }
    * { box-sizing: border-box; }
    body { background: var(--bg); color: var(--text); font-family: 'Plus Jakarta Sans', Inter, sans-serif; margin:0; }
    .mono { font-family: 'JetBrains Mono', ui-monospace, monospace; font-variant-numeric: tabular-nums; }
    .container-page { max-width: 1280px; margin: 0 auto; padding: 24px 20px 48px; }
    .panel { background: var(--surface); border: 1px solid var(--border); border-radius: 16px; }
    .panel-pad { padding: 20px; }
    .muted { color: var(--muted); }

    /* Top bar */
    .topbar { position: sticky; top: 0; z-index: 40; background: rgba(9,9,11,0.9); backdrop-filter: blur(10px); border-bottom: 1px solid var(--border); }
    .topbar-inner { max-width: 1280px; margin: 0 auto; padding: 14px 20px; display:flex; align-items:center; justify-content:space-between; gap:16px; flex-wrap:wrap; }
    .brand-title { margin:0; font-size: 20px; font-weight: 700; letter-spacing:-0.01em; }
    .brand-sub { margin-top:4px; font-size: 13px; color: var(--muted); }
    .telemetry { display:inline-flex; align-items:center; gap:8px; padding:8px 14px; border-radius:999px; background: rgba(249,115,22,0.1); border:1px solid rgba(249,115,22,0.3); color:#FDBA74; font-size:12px; }
    .telemetry .dot { width:6px; height:6px; border-radius:50%; background:var(--brand); box-shadow:0 0 8px var(--brand); }

    /* Sections */
    .section { margin-bottom: 24px; }
    .section-head { display:flex; align-items:flex-end; justify-content:space-between; gap:16px; margin-bottom: 14px; flex-wrap:wrap; }
    .section-title { margin:0; font-size: 16px; font-weight: 650; }
    .section-desc { margin:4px 0 0; font-size: 13px; color: var(--muted); }

    /* Alerts */
    .alert { padding: 12px 14px; border-radius: 10px; margin-bottom: 16px; font-size: 13px; border:1px solid transparent; }
    .alert-error { background: rgba(244,63,94,0.1); border-color: rgba(244,63,94,0.25); color: #FDA4AF; }
    .alert-success { background: rgba(16,185,129,0.1); border-color: rgba(16,185,129,0.25); color: #6EE7B7; }

    /* Upload */
    .upload-row { display:flex; gap:16px; align-items:stretch; flex-wrap:wrap; }
    .upload-main { flex: 1 1 320px; }
    .upload-actions { display:flex; gap:10px; align-items:center; flex-wrap:wrap; }
    .file-input-wrap { position: relative; flex: 1 1 220px; min-width: 0; }
    .file-input-wrap input[type=file] { position:absolute; inset:0; opacity:0; cursor:pointer; width:100%; }
    .file-display {
        display:flex; align-items:center; gap:10px; padding: 10px 14px; border-radius: 10px;
        background: #0f0f12; border: 1px dashed #3f3f46; color: var(--muted); font-size: 13px; min-height: 44px;
    }
    .file-display .name { color: #E4E4E7; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .btn { display:inline-flex; align-items:center; gap:8px; padding: 10px 16px; border-radius: 10px; border:1px solid var(--border); background: #18181B; color: var(--text); font-size: 13px; font-weight: 600; cursor:pointer; text-decoration:none; font-family:inherit; transition: all .15s ease; white-space:nowrap; }
    .btn:hover { background:#27272A; border-color:#3f3f46; }
    .btn-primary { background: var(--brand); border-color: var(--brand); color:#fff; }
    .btn-primary:hover { background:#ea6c0a; }
    .btn-ghost { background: transparent; }

    /* KPI */
    .kpi-grid { display:grid; grid-template-columns: repeat(4, minmax(0,1fr)); gap: 14px; }
    @media (max-width: 900px) { .kpi-grid { grid-template-columns: repeat(2, minmax(0,1fr)); } }
    @media (max-width: 520px) { .kpi-grid { grid-template-columns: 1fr; } }
    .kpi { padding: 18px; }
    .kpi-label { font-size: 11px; color: var(--muted); text-transform: uppercase; letter-spacing: .06em; margin-bottom: 8px; }
    .kpi-value { font-size: 30px; font-weight: 700; line-height: 1.1; }
    .kpi-meta { margin-top: 8px; font-size: 12px; color: #71717A; }

    /* Charts */
    .charts-grid { display:grid; grid-template-columns: minmax(0, 420px) minmax(0, 1fr); gap: 16px; }
    @media (max-width: 980px) { .charts-grid { grid-template-columns: 1fr; } }
    .chart-box { position: relative; height: 300px; width: 100%; }
    .chart-box-sm { position: relative; height: 280px; width: 100%; }

    /* History table */
    .table-wrap { overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; font-size: 13px; }
    th { text-align: left; padding: 12px 14px; color: var(--muted); font-weight: 600; font-size: 11px; text-transform: uppercase; letter-spacing: .05em; border-bottom: 1px solid var(--border); }
    td { padding: 14px; border-bottom: 1px solid #1c1c20; vertical-align: middle; }
    tr:last-child td { border-bottom: none; }
    tr:hover td { background: rgba(255,255,255,0.01); }
    .file-name { font-weight: 600; color: #F4F4F5; }
    .file-meta { color: var(--muted); font-size: 12px; margin-top: 3px; }
    .pill { display:inline-flex; align-items:center; padding: 4px 8px; border-radius: 999px; font-size: 11px; font-weight: 600; background:#18181B; border:1px solid #27272A; color:#D4D4D8; }
    .actions { display:flex; gap:8px; justify-content:flex-end; }
    .btn-sm { padding: 7px 12px; font-size: 12px; border-radius: 8px; }
    .btn-danger { color: #FDA4AF; border-color: rgba(244,63,94,0.25); background: rgba(244,63,94,0.06); }
    .btn-danger:hover { background: rgba(244,63,94,0.12); }

    .empty { padding: 40px 20px; text-align:center; color: var(--muted); }
    .empty .icon { font-size: 32px; margin-bottom: 10px; }
    .empty h3 { margin:0 0 6px; color: var(--text); font-size: 16px; }
    .empty p { margin:0; font-size: 13px; }
</style>
@endpush

@section('content')
<header class="topbar">
    <div class="topbar-inner">
        <div>
            <h1 class="brand-title">Menfess Sentiment Dashboard</h1>
            <div class="brand-sub">Kelola dataset, jalankan analisis Rust Engine, dan lihat ringkasan sentimen.</div>
        </div>
        <div class="telemetry mono">
            <span class="dot"></span>
            <span>Engine Ready • Port 8080</span>
        </div>
    </div>
</header>

<div class="container-page">
    @if($errors->any())
        <div class="alert alert-error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- 1. Upload / Tambah Data -->
    <section class="section">
        <div class="section-head">
            <div>
                <h2 class="section-title">1. Tambah Data Baru</h2>
                <p class="section-desc">Upload file JSON/CSV hasil scraping Apify untuk dianalisis oleh Rust Engine.</p>
            </div>
        </div>
        <div class="panel panel-pad">
            <form action="{{ route('dashboard.process') }}" method="POST" enctype="multipart/form-data" class="upload-row">
                @csrf
                <div class="upload-main">
                    <div class="file-input-wrap">
                        <input type="file" name="dataset" id="datasetFile" accept=".json,.csv" required>
                        <div class="file-display">
                            <span>📄</span>
                            <span class="name" id="fileName">Pilih file dataset (.json / .csv)...</span>
                        </div>
                    </div>
                    <div class="muted" style="font-size:12px; margin-top:8px;">Maks 5MB. Format didukung: JSON (Apify) atau CSV.</div>
                </div>
                <div class="upload-actions">
                    <button type="submit" class="btn btn-primary">⚡ Proses & Analisis</button>
                </div>
            </form>
        </div>
    </section>

    @if($analyses->isEmpty())
        <section class="section">
            <div class="panel">
                <div class="empty">
                    <div class="icon">📊</div>
                    <h3>Belum Ada Analisis</h3>
                    <p>Upload dataset pertama Anda di atas untuk melihat ringkasan dan grafik sentimen.</p>
                </div>
            </div>
        </section>
    @else
        @php
            $latest = $analyses->first();
            $latestResult = $latest->result ?? [];
            $latestSummary = $latestResult['summary'] ?? [];
            $latestSentiment = $latestResult['sentiment'] ?? ['positive' => 0, 'neutral' => 0, 'negative' => 0];
            $latestTrend = $latestResult['sentiment_trend'] ?? [];
            $latestKeywords = $latestResult['top_keywords'] ?? [];
            $totalSent = ($latestSentiment['positive'] ?? 0) + ($latestSentiment['neutral'] ?? 0) + ($latestSentiment['negative'] ?? 0);
        @endphp

        <!-- 2. Ringkasan Terbaru -->
        <section class="section">
            <div class="section-head">
                <div>
                    <h2 class="section-title">2. Ringkasan Analisis Terbaru</h2>
                    <p class="section-desc">Sumber: <span style="color:#E4E4E7;">{{ $latest->dataset_name }}</span> · {{ $latest->created_at->format('d M Y, H:i') }} · {{ $latest->created_at->diffForHumans() }}</p>
                </div>
                <a href="{{ route('dashboard.show', $latest) }}" class="btn">Buka Inspector →</a>
            </div>
            <div class="kpi-grid">
                <div class="panel kpi">
                    <div class="kpi-label">Total Teks Dianalisis</div>
                    <div class="kpi-value mono" style="color:#FAFAFA;">{{ number_format($latestSummary['total_texts_analyzed'] ?? $totalSent) }}</div>
                    <div class="kpi-meta">{{ number_format($latestSummary['total_posts'] ?? 0) }} post · {{ number_format($latestSummary['total_comments'] ?? 0) }} komentar</div>
                </div>
                <div class="panel kpi">
                    <div class="kpi-label">Positif</div>
                    <div class="kpi-value mono" style="color:var(--pos);">{{ number_format($latestSentiment['positive'] ?? 0) }}</div>
                    <div class="kpi-meta">{{ $totalSent > 0 ? round((($latestSentiment['positive'] ?? 0) / $totalSent) * 100, 1) : 0 }}% dari total</div>
                </div>
                <div class="panel kpi">
                    <div class="kpi-label">Netral</div>
                    <div class="kpi-value mono" style="color:#94A3B8;">{{ number_format($latestSentiment['neutral'] ?? 0) }}</div>
                    <div class="kpi-meta">{{ $totalSent > 0 ? round((($latestSentiment['neutral'] ?? 0) / $totalSent) * 100, 1) : 0 }}% dari total</div>
                </div>
                <div class="panel kpi">
                    <div class="kpi-label">Negatif</div>
                    <div class="kpi-value mono" style="color:var(--neg);">{{ number_format($latestSentiment['negative'] ?? 0) }}</div>
                    <div class="kpi-meta">Waktu proses: <span class="mono" style="color:#FDBA74;">{{ $latestResult['execution_time_ms'] ?? 0 }} ms</span></div>
                </div>
            </div>
        </section>

        <!-- 3. Visualisasi -->
        <section class="section">
            <div class="section-head">
                <div>
                    <h2 class="section-title">3. Visualisasi Sentimen</h2>
                    <p class="section-desc">Distribusi dan tren sentimen dari analisis terbaru.</p>
                </div>
            </div>
            <div class="charts-grid">
                <div class="panel panel-pad">
                    <h3 style="margin:0 0 14px; font-size:14px; font-weight:600;">Distribusi Sentimen</h3>
                    <div class="chart-box">
                        <canvas id="chartSentiment"></canvas>
                    </div>
                </div>
                <div class="panel panel-pad">
                    <h3 style="margin:0 0 14px; font-size:14px; font-weight:600;">Tren Sentimen per Hari</h3>
                    @if(count($latestTrend) > 0)
                        <div class="chart-box">
                            <canvas id="chartTrend"></canvas>
                        </div>
                    @else
                        <div class="empty" style="padding:30px 10px;">
                            <div class="icon">📈</div>
                            <h3>Belum ada data tren</h3>
                            <p>Data tren harian belum tersedia untuk analisis ini. Jalankan ulang analisis (upload ulang dataset) agar tren per hari terisi.</p>
                        </div>
                    @endif
                </div>
            </div>
        </section>

        <!-- 4. Keywords -->
        <section class="section">
            <div class="section-head">
                <div>
                    <h2 class="section-title">4. Top Keywords</h2>
                    <p class="section-desc">Kata yang paling sering muncul pada caption postingan.</p>
                </div>
            </div>
            <div class="panel panel-pad">
                <div class="chart-box-sm">
                    <canvas id="chartKeywords"></canvas>
                </div>
            </div>
        </section>

        <!-- 5. Riwayat -->
        <section class="section">
            <div class="section-head">
                <div>
                    <h2 class="section-title">5. Riwayat Analisis</h2>
                    <p class="section-desc">Semua dataset yang pernah dianalisis. Klik "Lihat Detail" untuk membuka Inspector.</p>
                </div>
            </div>
            <div class="panel">
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Dataset</th>
                                <th>Post</th>
                                <th>Komentar</th>
                                <th>Positif</th>
                                <th>Netral</th>
                                <th>Negatif</th>
                                <th>Waktu</th>
                                <th style="text-align:right;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($analyses as $a)
                                @php
                                    $res = $a->result ?? [];
                                    $sent = $res['sentiment'] ?? [];
                                    $pos = $sent['positive'] ?? 0;
                                    $neu = $sent['neutral'] ?? 0;
                                    $neg = $sent['negative'] ?? 0;
                                @endphp
                                <tr>
                                    <td>
                                        <div class="file-name">{{ $a->dataset_name }}</div>
                                        <div class="file-meta">{{ $a->created_at->format('d M Y, H:i') }}</div>
                                    </td>
                                    <td class="mono" style="color:#D4D4D8;">{{ number_format($a->total_posts) }}</td>
                                    <td class="mono" style="color:#D4D4D8;">{{ number_format($a->total_comments) }}</td>
                                    <td class="mono" style="color:#34D399;">{{ number_format($pos) }}</td>
                                    <td class="mono" style="color:#A1A1AA;">{{ number_format($neu) }}</td>
                                    <td class="mono" style="color:#FB7185;">{{ number_format($neg) }}</td>
                                    <td class="muted" style="white-space:nowrap;">{{ $a->created_at->diffForHumans() }}</td>
                                    <td>
                                        <div class="actions">
                                            <a href="{{ route('dashboard.show', $a) }}" class="btn btn-sm">Lihat Detail</a>
                                            <form action="{{ route('dashboard.destroy', $a) }}" method="POST" onsubmit="return confirm('Hapus analisis ini?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    @endif
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
// File input UI name
const fileInput = document.getElementById('datasetFile');
if (fileInput) {
    fileInput.addEventListener('change', function(e) {
        if (e.target.files.length > 0) {
            document.getElementById('fileName').textContent = e.target.files[0].name;
        }
    });
}
@if($analyses->isNotEmpty())

// Donut Chart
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
            backgroundColor: ['#34D399', '#94A3B8', '#FB7185'],
            borderWidth: 0,
            hoverOffset: 4,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '70%',
        plugins: {
            legend: { position: 'bottom', labels: { color: '#A1A1AA', font: { size: 12, family: 'Plus Jakarta Sans' } } },
        }
    }
});

// Trend Chart
const trendCanvas = document.getElementById('chartTrend');
if (trendCanvas) {
const trendCtx = trendCanvas.getContext('2d');
new Chart(trendCtx, {
    type: 'line',
    data: {
        labels: @json(collect($latestTrend)->pluck('date')),
        datasets: [
            {
                label: 'Positif',
                data: @json(collect($latestTrend)->pluck('positive')),
                borderColor: '#34D399',
                backgroundColor: 'rgba(52, 211, 153, 0.1)',
                fill: true,
                tension: 0.3,
                pointRadius: 2,
            },
            {
                label: 'Netral',
                data: @json(collect($latestTrend)->pluck('neutral')),
                borderColor: '#94A3B8',
                backgroundColor: 'rgba(148, 163, 184, 0.1)',
                fill: true,
                tension: 0.3,
                pointRadius: 2,
            },
            {
                label: 'Negatif',
                data: @json(collect($latestTrend)->pluck('negative')),
                borderColor: '#FB7185',
                backgroundColor: 'rgba(244, 63, 94, 0.1)',
                fill: true,
                tension: 0.3,
                pointRadius: 2,
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { position: 'top', labels: { color: '#A1A1AA', font: { size: 11, family: 'Plus Jakarta Sans' } } }
        },
        scales: {
            x: { ticks: { color: '#71717A', font: { size: 10 } }, grid: { color: 'rgba(255,255,255,0.04)' } },
            y: { beginAtZero: true, ticks: { color: '#71717A', font: { size: 10 } }, grid: { color: 'rgba(255,255,255,0.04)' } }
        }
    }
});
}

// Keywords Chart
const kwCtx = document.getElementById('chartKeywords').getContext('2d');
new Chart(kwCtx, {
    type: 'bar',
    data: {
        labels: @json(collect($latestKeywords)->take(15)->pluck('word')),
        datasets: [{
            label: 'Frekuensi',
            data: @json(collect($latestKeywords)->take(15)->pluck('count')),
            backgroundColor: '#F97316',
            borderRadius: 6,
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            x: { beginAtZero: true, ticks: { color: '#71717A', font: { size: 10 } }, grid: { color: 'rgba(255,255,255,0.04)' } },
            y: { ticks: { color: '#71717A', font: { size: 11, family: 'JetBrains Mono' } }, grid: { display: false } }
        }
    }
});
@endif
</script>
@endpush

@endsection
