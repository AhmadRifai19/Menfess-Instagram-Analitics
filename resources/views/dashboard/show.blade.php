@extends('layouts.app')

@section('title', 'Menfess Inspector — ' . $analysis->dataset_name)

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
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
        --pos-bg: rgba(16, 185, 129, 0.16);
        --pos-border: rgba(16, 185, 129, 0.35);
        --neu: #CBD5E1;
        --neu-bg: rgba(148, 163, 184, 0.12);
        --neg: #FB7185;
        --neg-bg: rgba(244, 63, 94, 0.16);
        --neg-border: rgba(244, 63, 94, 0.35);
        --negation: #FBBF24;
    }
    * { box-sizing: border-box; }
    body { background: var(--bg); color: var(--text); font-family: 'Plus Jakarta Sans', Inter, sans-serif; margin: 0; }
    .mono { font-family: 'JetBrains Mono', ui-monospace, monospace; font-variant-numeric: tabular-nums; }
    a { color: inherit; }

    /* Top bar */
    .topbar {
        position: sticky; top: 0; z-index: 50;
        background: rgba(9,9,11,0.9); backdrop-filter: blur(10px);
        border-bottom: 1px solid var(--border);
    }
    .topbar-inner {
        max-width: 1400px; margin: 0 auto; padding: 14px 20px;
        display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;
    }
    .brand-title { font-size: 18px; font-weight: 700; letter-spacing: -0.01em; margin: 0; }
    .brand-sub { font-size: 12px; color: var(--muted); margin-top: 2px; }
    .telemetry-pill {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 8px 14px; border-radius: 999px;
        background: rgba(249,115,22,0.1); border: 1px solid rgba(249,115,22,0.3);
        color: #FDBA74; font-size: 12px;
    }
    .telemetry-pill .dot { width: 6px; height: 6px; border-radius: 50%; background: var(--brand); box-shadow: 0 0 8px var(--brand); }
    .btn-upload {
        display: inline-flex; align-items: center; gap: 8px;
        padding: 10px 16px; border-radius: 10px; border: 1px solid var(--border);
        background: var(--surface); color: var(--text); font-size: 13px; font-weight: 600;
        text-decoration: none; transition: all .15s ease;
    }
    .btn-upload:hover { background: var(--surface-hover); border-color: #3f3f46; }
    .btn-primary { background: var(--brand); border-color: var(--brand); color: #fff; }
    .btn-primary:hover { background: #ea6c0a; }

    /* Layout */
    .page { max-width: 1400px; margin: 0 auto; padding: 20px; }
    .split { display: grid; grid-template-columns: minmax(0, 420px) minmax(0, 1fr); gap: 20px; align-items: start; }
    @media (max-width: 1024px) { .split { grid-template-columns: 1fr; } .left-panel { position: static !important; } }
    .left-panel { position: sticky; top: 84px; display: flex; flex-direction: column; gap: 16px; }
    .panel {
        background: var(--surface); border: 1px solid var(--border); border-radius: 16px;
        padding: 18px;
    }
    .panel-title { font-size: 13px; font-weight: 600; color: #E4E4E7; margin: 0 0 14px; display:flex; justify-content:space-between; align-items:center; }
    .panel-title span { color: var(--muted); font-weight: 500; font-size: 12px; }

    /* Pulse bar */
    .pulse-bar { width: 100%; height: 10px; border-radius: 999px; overflow: hidden; display: flex; background: #1f1f23; }
    .pulse-seg { height: 100%; transition: width .3s ease; }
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

    .muted { color: var(--muted); }
</style>
@endpush

@section('content')
<div class="container-page" style="max-width:1400px;margin:0 auto;padding:24px 20px 48px;">
<div class="feed-header" style="display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap;margin-bottom:20px;">
    <div>
        <h1 style="font-size:1.25rem;font-weight:700;margin:0;">Menfess Inspector</h1>
        <div style="color:var(--muted);font-size:0.85rem;margin-top:4px;">{{ $analysis->dataset_name }} • {{ $analysis->created_at->format('d M Y, H:i') }}</div>
    </div>
    <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
        <div style="display:inline-flex;align-items:center;gap:8px;padding:8px 14px;border-radius:999px;background:rgba(249,115,22,0.08);border:1px solid rgba(249,115,22,0.25);">
            <span style="width:6px;height:6px;border-radius:50%;background:#F97316;box-shadow:0 0 6px #F97316;"></span>
            <span class="mono" style="font-size:0.75rem;color:#FDBA74;">⚡ {{ number_format($summary['total_posts'] ?? 0) }} posts • {{ $executionTimeMs }} ms</span>
        </div>
        <a href="{{ route('dashboard') }}" class="btn" style="color:var(--muted);font-size:0.8rem;">← Kembali</a>
    </div>
</div>
</div>

<div class="page">
    <div class="split">
        <!-- LEFT: Overview & Controls -->
        <aside class="left-panel">
            <div class="panel">
                <div class="panel-title">Sentiment Pulse <span>{{ number_format(($sentiment['positive'] ?? 0) + ($sentiment['neutral'] ?? 0) + ($sentiment['negative'] ?? 0)) }} teks</span></div>
                @php
                    $total = max(1, ($sentiment['positive'] ?? 0) + ($sentiment['neutral'] ?? 0) + ($sentiment['negative'] ?? 0));
                    $posPct = (($sentiment['positive'] ?? 0) / $total) * 100;
                    $neuPct = (($sentiment['neutral'] ?? 0) / $total) * 100;
                    $negPct = (($sentiment['negative'] ?? 0) / $total) * 100;
                @endphp
                <div class="pulse-bar">
                    <div class="pulse-seg" style="width: {{ $posPct }}%; background: #34D399;"></div>
                    <div class="pulse-seg" style="width: {{ $neuPct }}%; background: #94A3B8;"></div>
                    <div class="pulse-seg" style="width: {{ $negPct }}%; background: #FB7185;"></div>
                </div>
                <div class="pulse-legend">
                    <span><i style="background:#34D399"></i>Positif {{ number_format($sentiment['positive'] ?? 0) }}</span>
                    <span><i style="background:#94A3B8"></i>Netral {{ number_format($sentiment['neutral'] ?? 0) }}</span>
                    <span><i style="background:#FB7185"></i>Negatif {{ number_format($sentiment['negative'] ?? 0) }}</span>
                </div>
            </div>

            <div class="panel">
                <div class="panel-title">Distribusi Sentimen <span class="muted">klik untuk filter</span></div>
                <div class="donut-wrap">
                    <canvas id="sentimentDonut"></canvas>
                    <div class="donut-center">
                        <div class="num mono" id="donutTotal">{{ number_format($total) }}</div>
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
                <div class="panel-title">Top Keywords <span>pada caption</span></div>
                <div style="display:flex; flex-wrap:wrap; gap:8px;">
                    @forelse($topKeywords->take(12) as $kw)
                        <span style="padding:6px 10px; border-radius:999px; background:#18181B; border:1px solid #27272A; font-size:12px; color:#D4D4D8;">
                            {{ $kw['word'] }} <span class="mono" style="color:#71717A;">{{ $kw['count'] }}</span>
                        </span>
                    @empty
                        <span class="muted" style="font-size:13px;">Tidak ada keyword.</span>
                    @endforelse
                </div>
            </div>
        </aside>

        <!-- RIGHT: Feed -->
        <main>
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
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
const ALL_TEXTS = @json($allTexts);
const SENTIMENT_COLORS = {
    positive: '#34D399',
    neutral: '#94A3B8',
    negative: '#FB7185',
};

// Simple lexicon for highlighting (matches Rust engine concepts, not identical)
const POS_WORDS = ['bagus','keren','mantap','senang','suka','cinta','love','hebat','gila','oke','oke','yakin','jujur','berani','sehat','cantik','ganteng','menarik','baik','baik','indah','syukur','berkah','untung','sempurna','luar biasa','suka','cinta','happy','best','favorite','favorit','pintar','pandai','juara','champion','kaget','bangga','bangga','makan','minum','jajan','travel','wisata','libur','pulang','kangen','rindu','gemes','gemoy','gemes','gemes'];
const NEG_WORDS = ['jelek','buruk','parah','gila','ampas','ngaco','bodoh','payah','busuk','racun','racun','nyesal','kecewa','kecewa','sedih','marah','marah','marah','muak','muak','muak','muak','muak','muak','muak','muak','muak'];
const NEGATION_WORDS = ['tidak','tidak','gk','gk','ga','ga','nggak','nggak','bukan','bukan','jangan','jangan','jangan','jangan','nggak','nggak','nggak','nggak'];

let activeFilter = 'all';
let activeSearch = '';
let activeSort = 'newest';

function escapeHtml(str) {
    return (str ?? '').replace(/[&<>"']/g, c => ({
        '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'
    }[c]));
}

function highlightText(text) {
    let safe = escapeHtml(text);
    const allWords = [...NEGATION_WORDS, ...POS_WORDS, ...NEG_WORDS];
    const sortedWords = [...new Set(allWords)].sort((a,b)=>b.length-a.length);
    let html = safe;
    for (const w of sortedWords) {
        const re = new RegExp(`(^|[^\w])${w}([\W]|$)`, 'gi');
        const cls = NEGATION_WORDS.includes(w) ? 'hl-negation' : (POS_WORDS.includes(w) ? 'hl-pos' : 'hl-neg');
        html = html.replace(re, (m, p1, p2) => `${p1}<mark class="${cls}">${w}</mark>${p2}`);
    }
    return html;
}

function formatRelativeTime(iso) {
    if (!iso) return 'N/A';
    const d = new Date(iso);
    if (isNaN(d.getTime())) return iso;
    const diff = Date.now() - d.getTime();
    if (diff < 60000) return 'baru saja';
    if (diff < 3600000) return Math.floor(diff/60000) + ' menit lalu';
    if (diff < 86400000) return Math.floor(diff/3600000) + ' jam lalu';
    if (diff < 7*86400000) return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' }) + ' ' + d.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
    return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
}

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
                <span class="feed-badge ${cls}">
                    <span>●</span> ${t.sentiment === 'positive' ? 'Positif' : (t.sentiment === 'negative' ? 'Negatif' : 'Netral')}
                    <span class="score">${sign}${t.score}</span>
                </span>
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
    {{ $sentiment['positive'] ?? 0 }},
    {{ $sentiment['neutral'] ?? 0 }},
    {{ $sentiment['negative'] ?? 0 }},
];
const donutChart = new Chart(donutCtx, {
    type: 'doughnut',
    data: {
        labels: ['Positif', 'Netral', 'Negatif'],
        datasets: [{
            data: sentValues,
            backgroundColor: ['#34D399', '#94A3B8', '#FB7185'],
            borderWidth: 0,
            hoverOffset: 4,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '68%',
        plugins: {
            legend: { display: false },
        },
        onClick: (e, elements) => {
            if (elements.length > 0) {
                const i = elements[0];
                activeFilter = ['positive','neutral','negative'][i];
                updateChips();
                renderFeed();
            }
        }
    }
});

document.querySelectorAll('#filterChips .chip').forEach(chip => {
    chip.addEventListener('click', () => {
        activeFilter = chip.dataset.filter;
        updateChips();
        renderFeed();
    });
});

function updateChips() {
    document.querySelectorAll('#filterChips .chip').forEach(chip => {
        chip.classList.toggle('active', chip.dataset.filter === activeFilter);
    });
}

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
    updateChips();
    renderFeed();
});

renderFeed();
</script>
@endpush

@endsection