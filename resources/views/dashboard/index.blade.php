@extends('layouts.app')

@section('title', 'Menfess Inspector')

@push('styles')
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
        --negation: #FBBF24;
    }
    * { box-sizing: border-box; }
    body { background: var(--bg); color: var(--text); font-family: 'Plus Jakarta Sans', Inter, sans-serif; margin:0; }
    .mono { font-family: 'JetBrains Mono', ui-monospace, monospace; font-variant-numeric: tabular-nums; }
    .container-page { max-width: 1400px; margin: 0 auto; padding: 24px 20px 48px; }

    /* Top bar */
    .topbar { position: sticky; top: 0; z-index: 50; background: rgba(9,9,11,0.9); backdrop-filter: blur(10px); border-bottom: 1px solid var(--border); }
    .topbar-inner { max-width: 1400px; margin: 0 auto; padding: 14px 20px; display:flex; align-items:center; justify-content:space-between; gap:16px; flex-wrap:wrap; }
    .brand-title { margin:0; font-size: 20px; font-weight: 700; letter-spacing:-0.01em; }
    .brand-sub { margin-top:4px; font-size: 13px; color: var(--muted); }
    .telemetry-pill { display:inline-flex; align-items:center; gap:8px; padding:8px 14px; border-radius:999px; background: rgba(249,115,22,0.1); border:1px solid rgba(249,115,22,0.3); color:#FDBA74; font-size:12px; }
    .telemetry-pill .dot { width:6px; height:6px; border-radius:50%; background:var(--brand); box-shadow:0 0 8px var(--brand); }

    /* Layout */
    .page { overflow:hidden; }
    .split { display:grid; grid-template-columns: minmax(0, 420px) minmax(0, 1fr); gap: 24px; align-items: start; }
    @media (max-width: 1024px) { .split { grid-template-columns: 1fr; gap: 0; } .left-panel { position: static !important; order: 2; } }
    .left-panel { order: 1; }
    .panel { background: var(--surface); border: 1px solid var(--border); border-radius: 16px; }
    .panel-pad { padding: 20px; }
    .muted { color: var(--muted); }

    /* Pulse bar */
    .pulse-bar { width: 100%; height: 10px; border-radius: 999px; overflow: hidden; display: flex; background: #1f1f23; margin: 10px 0; }
    .pulse-seg { height: 100%; transition: width .3s ease; flex: 1; }
    .pulse-legend { display: flex; gap: 14px; margin-top: 10px; flex-wrap: wrap; font-size: 12px; color: var(--muted); }
    .pulse-legend i { display:inline-block; width:8px; height:8px; border-radius:50%; margin-right:6px; vertical-align:middle; }

    /* Donut */
    .donut-wrap { position: relative; height: 260px; }
    .donut-center {
        position:absolute; inset:0; display:flex; flex-direction:column; align-items:center; justify-content:center;
        pointer-events:none;
    }
    .donut-center .num { font-size: 28px; font-weight: 700; }
    .donut-center .lbl { font-size: 11px; color: var(--muted); text-transform: uppercase; letter-spacing: .06em; }

    /* Filters */
    .chips { display: flex; flex-wrap: wrap; gap: 8px; }
    .chip {
        padding: 7px 12px; border-radius: 999px; border: 1px solid var(--border);
        background: transparent; color: var(--muted); font-size: 12px; font-weight: 600;
        cursor: pointer; transition: all .15s ease; font-family: inherit;
    }
    .chip:hover { border-color: #3f3f46; color: var(--text); }
    .chip.active { color: #fff; border-color: #52525b; background: #27272A; }
    .chip.active.pos { color: var(--pos); border-color: var(--pos-border); background: var(--pos-bg); }
    .chip.active.neu { color: var(--neu); border-color: rgba(148,163,184,0.35); background: var(--neu-bg); }
    .chip.active.neg { color: var(--neg); border-color: var(--neg-border); background: var(--neg-bg); }

    .controls-row { display: flex; gap: 10px; margin-top: 12px; flex-wrap: wrap; }
    .search-input, .sort-select {
        background: #0f0f12; border: 1px solid var(--border); color: var(--text);
        padding: 10px 12px; border-radius: 10px; font-size: 13px; font-family: inherit;
        outline: none; transition: border-color .15s ease;
    }
    .search-input { flex: 1; min-width: 0; }
    .search-input:focus, .sort-select:focus { border-color: #52525b; }
    .search-input::placeholder { color: #71717a; }
    .sort-select option { background: #111114; }

    /* Feed */
    .feed-header { display:flex; justify-content:space-between; align-items:center; margin-bottom: 12px; gap:12px; flex-wrap:wrap; }
    .feed-title { font-size: 15px; font-weight: 600; margin:0; }
    .feed-count { font-size: 12px; color: var(--muted); }
    .feed-list { display: flex; flex-direction: column; gap: 12px; }

    .feed-card {
        background: var(--surface); border: 1px solid var(--border); border-radius: 14px;
        padding: 16px 18px; transition: all .15s ease;
    }
    .feed-card:hover { background: var(--surface-hover); border-color: #3f3f46; transform: translateY(-1px); }
    .feed-meta { display:flex; justify-content:space-between; align-items:flex-start; gap:12px; margin-bottom: 10px; flex-wrap:wrap; }
    .feed-time { font-size: 12px; color: var(--muted); }
    .feed-badge {
        display:inline-flex; align-items:center; gap:8px; padding: 4px 10px; border-radius: 999px;
        font-size: 11px; font-weight: 700; letter-spacing: .02em;
    }
    .feed-badge.pos { color: var(--pos); background: var(--pos-bg); border: 1px solid var(--pos-border); }
    .feed-badge.neu { color: var(--neu); background: var(--neu-bg); border: 1px solid rgba(148,163,184,0.25); }
    .feed-badge.neg { color: var(--neg); background: var(--neg-bg); border: 1px solid var(--neg-border); }
    .feed-badge .score { font-family: 'JetBrains Mono', monospace; font-weight: 600; }
    .feed-body {
        font-size: 14px; line-height: 1.75; color: #E4E4E7; white-space: pre-wrap; word-wrap: break-word;
    }
    .feed-footer { margin-top: 12px; padding-top: 10px; border-top: 1px dashed #27272A; font-size: 11px; color: #71717A; }
    .feed-footer .trigger { color: #A1A1AA; }

    /* Highlights */
    mark.hl-pos {
        background: var(--pos-bg); color: #6EE7B7; border: 1px solid rgba(16,185,129,0.2);
        padding: 0 3px; border-radius: 4px;
    }
    mark.hl-neg {
        background: var(--neg-bg); color: #FDA4AF; border: 1px solid rgba(244,63,94,0.2);
        padding: 0 3px; border-radius: 4px;
    }
    mark.hl-negation {
        background: transparent; color: var(--negation);
        border-bottom: 1px dashed rgba(251, 191, 36, 0.7);
        padding: 0 2px;
    }

    /* Empty state */
    .empty-feed {
        padding: 48px 20px; text-align: center; border: 1px dashed #3f3f46; border-radius: 14px;
        background: rgba(255,255,255,0.01);
    }
    .empty-feed h3 { margin: 0 0 8px; font-size: 16px; }
    .empty-feed p { margin: 0 0 16px; color: var(--muted); font-size: 13px; }
    .btn-reset {
        padding: 9px 14px; border-radius: 10px; border: 1px solid var(--border);
        background: var(--surface); color: var(--text); font-size: 13px; cursor: pointer;
    }
    .btn-reset:hover { background: var(--surface-hover); }

    /* KPI */
    .kpi-grid { display:grid; grid-template-columns: repeat(4, minmax(0,1fr)); gap: 14px; }
    @media (max-width: 900px) { .kpi-grid { grid-template-columns: repeat(2, minmax(0,1fr)); } }
    @media (max-width: 520px) { .kpi-grid { grid-template-columns: 1fr; } }
    .kpi { padding: 18px; }
    .kpi-label { font-size: 11px; color: var(--muted); text-transform: uppercase; letter-spacing: .06em; margin-bottom: 8px; }
    .kpi-value { font-size: 30px; font-weight: 700; line-height: 1.1; }
    .kpi-meta { margin-top: 8px; font-size: 12px; color: #71717A; }

    /* Table */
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
            <h1 class="brand-title">Menfess Inspector</h1>
            <div class="brand-sub">Kelola dataset, jalankan analisis, dan baca feed menfess.</div>
        </div>
        <div class="telemetry-pill mono">
            <span class="dot"></span>
            <span>⚡ {{ number_format($summary['total_posts'] ?? 0) }} posts • {{ $executionTimeMs }} ms</span>
        </div>
        <a href="{{ route('dashboard.process') }}" class="btn btn-primary">Upload JSON</a>
    </div>
</header>

<div class="container-page">
    @if($analyses->isEmpty())
        <section class="section" style="order:2;">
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
            $summary = $latestSummary;
            $latestSentiment = $latestResult['sentiment'] ?? ['positive' => 0, 'neutral' => 0, 'negative' => 0];
            $latestTrend = $latestResult['sentiment_trend'] ?? [];
            $latestKeywords = collect($latestResult['top_keywords'] ?? []);
            $executionTimeMs = $executionTimeMs ?? ($latestResult['execution_time_ms'] ?? 0);
            $totalSent = max(1, ($latestSentiment['positive'] ?? 0) + ($latestSentiment['neutral'] ?? 0) + ($latestSentiment['negative'] ?? 0));
            $posPct = (($latestSentiment['positive'] ?? 0) / $totalSent) * 100;
            $neuPct = (($latestSentiment['neutral'] ?? 0) / $totalSent) * 100;
            $negPct = (($latestSentiment['negative'] ?? 0) / $totalSent) * 100;
        @endphp

        <!-- LEFT PANEL: Overview & Controls -->
        <aside class="left-panel">
            <div class="panel">
                <div class="panel-title">Sentiment Pulse <span>{{ number_format($totalSent) }} teks</span></div>
                <div class="pulse-bar">
                    <div class="pulse-seg" style="width: {{ $posPct }}%; background: var(--pos);"></div>
                    <div class="pulse-seg" style="width: {{ $neuPct }}%; background: var(--neu);"></div>
                    <div class="pulse-seg" style="width: {{ $negPct }}%; background: var(--neg);"></div>
                </div>
                <div class="pulse-legend">
                    <span><i style="background:var(--pos)"></i>Positif {{ number_format($latestSentiment['positive'] ?? 0) }}</span>
                    <span><i style="background:var(--neu)"></i>Netral {{ number_format($latestSentiment['neutral'] ?? 0) }}</span>
                    <span><i style="background:var(--neg)"></i>Negatif {{ number_format($latestSentiment['negative'] ?? 0) }}</span>
                </div>
            </div>

            <div class="panel">
                <div class="panel-title">Distribusi Sentimen <span class="muted">klik untuk filter</span></div>
                <div class="donut-wrap">
                    <canvas id="sentimentDonut"></canvas>
                    <div class="donut-center">
                        <div class="num mono" id="donutTotal">{{ number_format($totalSent) }}</div>
                        <div class="lbl">Total</div>
                    </div>
                </div>
            </div>

            <div class="panel">
                <div class="panel-title">Filter & Pencarian</div>
                <div class="chips" id="filterChips">
                    <button class="chip active" data-filter="all">Semua</button>
                    <button class="chip pos" data-filter="positive">Positif</button>
                    <button class="chip neu" data-filter="neutral">Netral</button>
                    <button class="chip neg" data-filter="negative">Negatif</button>
                </div>
                <div class="controls-row">
                    <input type="text" id="searchInput" class="search-input" placeholder="Cari kata kunci..." />
                    <select id="sortSelect" class="sort-select">
                        <option value="newest">Terbaru</option>
                        <option value="score_desc">Skor Tertinggi</option>
                        <option value="score_asc">Skor Terendah</option>
                    </select>
                </div>
            </div>

            <div class="panel">
                <div class="panel-title">Top Keywords</div>
                <div style="display:flex; flex-wrap:wrap; gap:8px;">
                    @forelse($latestKeywords->take(12) as $kw)
                        <span style="padding:6px 10px; border-radius:999px; background:#18181B; border:1px solid #27272A; font-size:12px; color:#D4D4D8;">
                            {{ $kw['word'] }} <span class="mono" style="color:#71717A;">{{ $kw['count'] }}</span>
                        </span>
                    @empty
                        <span class="muted" style="font-size:13px;">Tidak ada keyword.</span>
                    @endforelse
                </div>
            </div>
        </aside>

        <!-- RIGHT PANEL: Social Feed Stream -->
        <main style="order:2;">
            <div class="feed-header">
                <div>
                    <h2 class="feed-title">Social Feed Stream</h2>
                    <div class="feed-count"><span id="feedCount">0</span> item ditampilkan</div>
                </div>
                <div class="muted" style="font-size:12px;">Highlight: <mark class="hl-pos">positif</mark> <mark class="hl-neg">negatif</mark> <mark class="hl-negation">negasi</mark></div>
            </div>

            <div id="feedList" class="feed-list"></div>
            <div id="emptyState" class="empty-feed" style="display:none;">
                <h3>Tidak ada hasil</h3>
                <p>Filter atau pencarian tidak menemukan menfess yang cocok.</p>
                <button class="btn-reset" id="resetFilters">Reset Filter</button>
            </div>
        </main>
    @endif
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
// Dummy data for initial render - will be overridden by Laravel Blade variables
@php
    $allTextsJson = [];
    if ($analyses->isNotEmpty()) {
        $res = $analyses->first()->result ?? [];
        $allTextsJson = $res['all_texts'] ?? [];
        if (empty($allTextsJson)) {
            $allTextsJson = array_merge($res['top_positive_texts'] ?? [], $res['top_negative_texts'] ?? []);
        }
    }
@endphp
const ALL_TEXTS = @json($allTextsJson);

const SENTIMENT_COLORS = {
    positive: '{{ $pos }}',
    neutral: '{{ $neu }}',
    negative: '{{ $neg }}',
};

// Simple highlight function
function highlightText(text) {
    if (!text) return '';
    const safe = text.replace(/[&<>"']/g, c => ({
        '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'
    }[c]));
    // Basic highlighting without full lexicon
    const pos = ['bagus','keren','mantap','senang','suka'];
    const neg = ['jelek','buruk','parah','gila','ampas'];
    let html = safe;
    for (const w of pos) {
        const re = new RegExp(`(^|[^\w])${w}([\W]|$)`, 'gi');
        html = html.replace(re, '<mark style="background:#34D399;color:#6EE7B7;padding:0 3px;border-radius:4px;">$&</mark>');
    }
    for (const w of neg) {
        const re = new RegExp(`(^|[^\w])${w}([\W]|$)`, 'gi');
        html = html.replace(re, '<mark style="background:#FB7185;color:#FDA4AF;padding:0 3px;border-radius:4px;">$&</mark>');
    }
    return html;
}

function formatRelativeTime(iso) {
    if (!iso) return 'Baru';
    const d = new Date(iso);
    if (isNaN(d.getTime())) return 'Baru';
    const diff = Date.now() - d.getTime();
    if (diff < 60000) return 'Baru';
    if (diff < 3600000) return Math.floor(diff/60000) + ' menit';
    if (diff < 86400000) return Math.floor(diff/3600000) + ' jam';
    return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' });
}

let activeFilter = 'all';
let activeSearch = '';
let activeSort = 'newest';

function currentItems() {
    let items = ALL_TEXTS.filter(t => {
        if (activeFilter !== 'all' && t.sentiment !== activeFilter) return false;
        if (activeSearch && !t.text.toLowerCase().includes(activeSearch)) return false;
        return true;
    });
    items = items.slice();
    if (activeSort === 'newest') {
        items.sort((a,b) => {
            const ta = a.timestamp ? new Date(a.timestamp).getTime() : 0;
            const tb = b.timestamp ? new Date(b.timestamp).getTime() : 0;
            return tb - ta;
        });
    } else if (activeSort === 'score_desc') {
        items.sort((a,b) => b.score - a.score);
    } else if (activeSort === 'score_asc') {
        items.sort((a,b) => a.score - b.score);
    }
    return items;
}

function renderFeed() {
    const items = currentItems();
    document.getElementById('feedCount').textContent = items.length;
    const feed = document.getElementById('feedList');
    const empty = document.getElementById('emptyState');
    feed.innerHTML = '';
    empty.style.display = items.length === 0 ? 'block' : 'none';

    items.slice(0, 200).forEach((t, idx) => {
        const cls = t.sentiment === 'positive' ? 'pos' : (t.sentiment === 'negative' ? 'neg' : 'neu');
        const sign = t.score > 0 ? '+' : '';
        const card = document.createElement('div');
        card.className = 'feed-card';
        card.innerHTML = `
            <div class="feed-meta">
                <span class="feed-time">${formatRelativeTime(t.timestamp)}</span>
                <span class="feed-badge ${cls}"><span>●</span> ${t.sentiment} <span class="score">${sign}${t.score}</span></span>
            </div>
            <div class="feed-body">${highlightText(t.text)}</div>
            ${t.likes ? `<div class="feed-footer">❤️ ${t.likes} likes ${t.is_comment ? '• komentar' : ''}</div>` : ''}
        `;
        feed.appendChild(card);
    });
}

// Donut chart
const donutCtx = document.getElementById('sentimentDonut').getContext('2d');
const sentValues = [
    {{ $latestSentiment['positive'] ?? 0 }},
    {{ $latestSentiment['neutral'] ?? 0 }},
    {{ $latestSentiment['negative'] ?? 0 }},
];
new Chart(donutCtx, {
    type: 'doughnut',
    data: { labels: ['Positif','Netral','Negatif'], datasets: [{ data: sentValues, backgroundColor: ['{{ $pos }}','{{ $neu }}','{{ $neg }}'], borderWidth: 0, hoverOffset: 4 }] },
    options: { responsive: true, maintainAspectRatio: false, cutout: '70%', plugins: { legend: { position: 'bottom', labels: { color: '{{ $muted }}', font: { size: 12 } } } } }
});

// Trend chart
const trendCtx = document.getElementById('chartTrend').getContext('2d');
new Chart(trendCtx, {
    type: 'line',
    data: {
        labels: @json($latestTrend ? collect($latestTrend)->pluck('date') : []),
        datasets: [
            { label: 'Positif', data: @json($latestTrend ? collect($latestTrend)->pluck('positive') : []), borderColor: '{{ $pos }}', backgroundColor: 'rgba(52,211,153,0.1)', fill: true, tension: 0.3, pointRadius: 2 },
            { label: 'Netral', data: @json($latestTrend ? collect($latestTrend)->pluck('neutral') : []), borderColor: '{{ $neu }}', backgroundColor: 'rgba(148,163,184,0.1)', fill: true, tension: 0.3, pointRadius: 2 },
            { label: 'Negatif', data: @json($latestTrend ? collect($latestTrend)->pluck('negative') : []), borderColor: '{{ $neg }}', backgroundColor: 'rgba(244,63,94,0.1)', fill: true, tension: 0.3, pointRadius: 2 }
        ]
    },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'top', labels: { color: '{{ $muted }}', font: { size: 11 } } } }, scales: { x: { ticks: { color: '{{ $muted }}', font: { size: 10 } }, grid: { color: 'rgba(255,255,255,0.04)' } }, y: { beginAtZero: true, ticks: { color: '{{ $muted }}', font: { size: 10 } }, grid: { color: 'rgba(255,255,255,0.04)' } } } }
});

// Keywords chart
const kwCtx = document.getElementById('chartKeywords').getContext('2d');
new Chart(kwCtx, {
    type: 'bar',
    data: { labels: @json($latestKeywords->take(15)->pluck('word')), datasets: [{ label: 'Frekuensi', data: @json($latestKeywords->take(15)->pluck('count')), backgroundColor: '#F97316', borderRadius: 6 }] },
    options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true, ticks: { color: '{{ $muted }}', font: { size: 10 } }, grid: { color: 'rgba(255,255,255,0.04)' } }, y: { ticks: { color: '{{ $muted }}', font: { size: 11, family: 'JetBrains Mono' } }, grid: { display: false } } } }
});

// Filters
document.querySelectorAll('#filterChips .chip').forEach(chip => {
    chip.addEventListener('click', () => {
        activeFilter = chip.dataset.filter;
        document.querySelectorAll('#filterChips .chip').forEach(c => c.classList.toggle('active', c.dataset.filter === activeFilter));
        renderFeed();
    });
});

document.getElementById('searchInput').addEventListener('input', (e) => {
    activeSearch = e.target.value.trim().toLowerCase();
    renderFeed();
});

document.getElementById('sortSelect').addEventListener('change', (e) => {
    activeSort = e.target.value;
    renderFeed();
});

document.getElementById('resetFilters').addEventListener('click', () => {
    activeFilter = 'all';
    activeSearch = '';
    activeSort = 'newest';
    document.getElementById('searchInput').value = '';
    document.getElementById('sortSelect').value = 'newest';
    document.querySelectorAll('#filterChips .chip').forEach(c => c.classList.remove('active'));
    document.querySelector('#filterChips .chip[data-filter="all"]').classList.add('active');
    renderFeed();
});

renderFeed();
</script>
@endpush