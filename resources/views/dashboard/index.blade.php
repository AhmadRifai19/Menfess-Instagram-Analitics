@extends('layouts.app')

@section('title', 'Menfess Inspector')

@push('styles')
<style>
    :root {
        --pos-bg: rgba(16,185,129,0.16);
        --pos-border: rgba(16,185,129,0.35);
        --neu-bg: rgba(148,163,184,0.12);
        --neg-bg: rgba(244,63,94,0.16);
        --neg-border: rgba(244,63,94,0.35);
    }
    .split { display:grid; grid-template-columns: minmax(0, 420px) minmax(0, 1fr); gap: 24px; align-items: start; }
    @media (max-width: 1024px) { .split { grid-template-columns: 1fr; } }
    .left-panel { position: sticky; top: 1.5rem; }

    /* Panel & padding untuk konsistensi UI */
    .panel { background: #111114; border: 1px solid #3f3f46; border-radius: 1rem; }
    .panel-pad { padding: 1rem; }
    .truncate { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

    .panel-title { font-size: 0.875rem; font-weight: 600; margin-bottom: 14px; display: flex; justify-content: space-between; align-items: center; }
    .panel-title span { color: var(--muted); font-weight: 500; font-size: 0.8rem; }

    .pulse-bar { width: 100%; height: 10px; border-radius: 999px; overflow: hidden; display: flex; background: #1f1f23; }
    .pulse-seg { height: 100%; }
    .pulse-legend { display: flex; gap: 14px; margin-top: 10px; flex-wrap: wrap; font-size: 0.75rem; color: var(--muted); }
    .pulse-legend i { display:inline-block; width:8px; height:8px; border-radius:50%; margin-right:6px; vertical-align:middle; }

    .donut-wrap { position: relative; height: 240px; }
    .donut-center { position:absolute; inset:0; display:flex; flex-direction:column; align-items:center; justify-content:center; pointer-events:none; }
    .donut-center .num { font-size: 28px; font-weight: 700; }
    .donut-center .lbl { font-size: 0.7rem; color: var(--muted); text-transform: uppercase; letter-spacing: .06em; }

    .chips { display: flex; flex-wrap: wrap; gap: 8px; }
    .chip {
        padding: 7px 12px; border-radius: 999px; border: 1px solid var(--border);
        background: transparent; color: var(--muted); font-size: 0.75rem; font-weight: 600;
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
        padding: 9px 12px; border-radius: 10px; font-size: 0.8rem; font-family: inherit;
        outline: none;
    }
    .search-input { flex: 1; min-width: 0; }
    .search-input::placeholder { color: #52525b; }
    .sort-select option { background: #111114; }

    .feed-header { display:flex; justify-content:space-between; align-items:center; margin-bottom: 12px; gap:12px; flex-wrap:wrap; }
    .feed-title { font-size: 1rem; font-weight: 600; margin:0; }
    .feed-count { font-size: 0.75rem; color: var(--muted); }
    .feed-list { display: flex; flex-direction: column; gap: 12px; }

    .feed-card {
        background: var(--surface); border: 1px solid var(--border); border-radius: 14px;
        padding: 16px 18px; transition: all .15s ease;
    }
    .feed-card:hover { background: var(--surface-hover); border-color: #3f3f46; transform: translateY(-1px); }
    .feed-meta { display:flex; justify-content:space-between; align-items:flex-start; gap:12px; margin-bottom: 10px; flex-wrap:wrap; }
    .feed-time { font-size: 0.75rem; color: var(--muted); }
    .feed-badge {
        display:inline-flex; align-items:center; gap:8px; padding: 4px 10px; border-radius: 999px;
        font-size: 0.7rem; font-weight: 700;
    }
    .feed-badge.pos { color: var(--pos); background: var(--pos-bg); border: 1px solid var(--pos-border); }
    .feed-badge.neu { color: var(--neu); background: var(--neu-bg); border: 1px solid rgba(148,163,184,0.25); }
    .feed-badge.neg { color: var(--neg); background: var(--neg-bg); border: 1px solid var(--neg-border); }
    .feed-badge .score { font-family: 'JetBrains Mono', monospace; font-weight: 600; }
    .feed-body { font-size: 0.875rem; line-height: 1.75; color: #E4E4E7; white-space: pre-wrap; word-wrap: break-word; }
    .feed-footer { margin-top: 12px; padding-top: 10px; border-top: 1px dashed #27272A; font-size: 0.7rem; color: #71717A; }

    mark.hl-pos { background: var(--pos-bg); color: #6EE7B7; border: 1px solid rgba(16,185,129,0.2); padding: 0 3px; border-radius: 4px; }
    mark.hl-neg { background: var(--neg-bg); color: #FDA4AF; border: 1px solid rgba(244,63,94,0.2); padding: 0 3px; border-radius: 4px; }
    mark.hl-negation { background: transparent; color: #FBBF24; border-bottom: 1px dashed rgba(251,191,36,0.7); padding: 0 2px; }

    .empty-feed {
        padding: 48px 20px; text-align: center; border: 1px dashed #3f3f46; border-radius: 14px;
        background: rgba(255,255,255,0.01);
    }
    .empty-feed h3 { margin: 0 0 8px; font-size: 1rem; }
    .empty-feed p { margin: 0 0 16px; color: var(--muted); font-size: 0.8rem; }
    .btn-reset {
        padding: 9px 14px; border-radius: 10px; border: 1px solid var(--border);
        background: var(--surface); color: var(--text); font-size: 0.8rem; cursor: pointer;
    }
    .btn-reset:hover { background: var(--surface-hover); }
</style>
@endpush

@section('content')
    @if($analyses->isEmpty())
        <div class="panel panel-pad">
            <div class="empty">
                <div class="icon">📊</div>
                <h3>Belum Ada Analisis</h3>
                <p>Klik tombol <strong>+ Upload JSON</strong> di sidebar untuk memulai analisis sentimen pertama Anda.</p>
            </div>
        </div>
    @else
        @php
            $latest = $analyses->first();
            $latestResult = $latest->result ?? [];
            $latestSummary = $latestResult['summary'] ?? [];
            $latestSentiment = $latestResult['sentiment'] ?? ['positive' => 0, 'neutral' => 0, 'negative' => 0];
            $latestTrend = $latestResult['sentiment_trend'] ?? [];
            $latestKeywords = collect($latestResult['top_keywords'] ?? []);
            $executionTimeMs = $latestResult['execution_time_ms'] ?? 0;
            $totalSent = max(1, ($latestSentiment['positive'] ?? 0) + ($latestSentiment['neutral'] ?? 0) + ($latestSentiment['negative'] ?? 0));
            $posPct = (($latestSentiment['positive'] ?? 0) / $totalSent) * 100;
            $neuPct = (($latestSentiment['neutral'] ?? 0) / $totalSent) * 100;
            $negPct = (($latestSentiment['negative'] ?? 0) / $totalSent) * 100;
        @endphp

        <div class="split">
            <!-- LEFT PANEL: Overview & Controls -->
            <aside class="left-panel" style="display:flex; flex-direction:column; gap:16px;">
                <!-- Telemetry -->
                <div class="panel panel-pad">
                    <div class="panel-title">Telemetry</div>
                    <div style="display:flex; align-items:center; gap:8px; padding:8px 14px; border-radius:999px; background: rgba(249,115,22,0.08); border:1px solid rgba(249,115,22,0.25); width:fit-content;">
                        <span style="width:6px;height:6px;border-radius:50%;background:#F97316;box-shadow:0 0 6px #F97316;"></span>
                        <span class="mono" style="font-size:0.75rem; color:#FDBA74;">
                            ⚡ {{ number_format($latestSummary['total_posts'] ?? 0) }} posts • {{ $executionTimeMs }} ms
                        </span>
                    </div>
                    <div style="margin-top: 12px; font-size: 0.8rem; color: var(--muted);">
                        Dataset: <strong style="color: var(--text);" title="{{ $latest->dataset_name }}" class="truncate">{{ $latest->dataset_name }}</strong>
                        <br>{{ $latest->created_at->diffForHumans() }}
                    </div>
                </div>

                <!-- Pulse Bar -->
                <div class="panel panel-pad">
                    <div class="panel-title">Sentiment Pulse <span>{{ number_format($totalSent) }} teks</span></div>
                    <div style="font-size: 0.75rem; color: var(--muted); margin-bottom: 10px;">Total teks = {{ number_format($totalSent) }} pos + net + neg</div>
                    <div class="pulse-bar">
                        <div class="pulse-seg" style="width:{{ $posPct }}%; background: #34D399;"></div>
                        <div class="pulse-seg" style="width:{{ $neuPct }}%; background: #94A3B8;"></div>
                        <div class="pulse-seg" style="width:{{ $negPct }}%; background: #FB7185;"></div>
                    </div>
                    <div class="pulse-legend">
                        <span><i style="background:#34D399"></i>{{ number_format($latestSentiment['positive'] ?? 0) }} pos</span>
                        <span><i style="background:#94A3B8"></i>{{ number_format($latestSentiment['neutral'] ?? 0) }} net</span>
                        <span><i style="background:#FB7185"></i>{{ number_format($latestSentiment['negative'] ?? 0) }} neg</span>
                    </div>
                </div>

                <!-- Donut Chart -->
                <div class="panel panel-pad">
                    <div class="panel-title">Distribusi <span class="muted">klik segmen untuk filter</span></div>
                    <div class="donut-wrap" style="height: 200px;">
                        <canvas id="sentimentDonut"></canvas>
                        <div class="donut-center">
                            <div class="num mono">{{ number_format($totalSent) }}</div>
                            <div class="lbl">Total Teks</div>
                        </div>
                    </div>
                </div>

                <!-- Filters -->
                <div class="panel panel-pad">
                    <div class="panel-title">Filter & Pencarian</div>
                    <div class="chips" id="filterChips">
                        <button class="chip active" data-filter="all">Semua</button>
                        <button class="chip pos" data-filter="positive">Positif</button>
                        <button class="chip neu" data-filter="neutral">Netral</button>
                        <button class="chip neg" data-filter="negative">Negatif</button>
                    </div>
                    <div class="controls-row">
                        <input type="text" id="searchInput" class="search-input" placeholder="Cari kata kunci di feed..." />
                        <select id="sortSelect" class="sort-select">
                            <option value="newest">Terbaru</option>
                            <option value="score_desc">Skor Tertinggi</option>
                            <option value="score_asc">Skor Terendah</option>
                        </select>
                    </div>
                </div>

                <!-- Top Keywords -->
                <div class="panel panel-pad">
                    <div class="panel-title">Top Keywords</div>
                    <div style="display:flex; flex-wrap:wrap; gap:6px;">
                        @forelse($latestKeywords->take(12) as $kw)
                            <span style="padding:5px 10px; border-radius:999px; background:#18181B; border:1px solid #27272A; font-size:0.75rem; color:#D4D4D8;">
                                {{ $kw['word'] }} <span class="mono" style="color:#71717A;">{{ $kw['count'] }}</span>
                            </span>
                        @empty
                            <span class="muted" style="font-size:0.8rem;">Tidak ada keyword.</span>
                        @endforelse
                    </div>
                </div>
            </aside>

            <!-- RIGHT PANEL: Social Feed Stream -->
            <main>
                <div class="feed-header">
                    <div>
                        <h2 class="feed-title">Social Feed Stream</h2>
                        <div class="feed-count"><span id="feedCount">0</span> item ditampilkan</div>
                    </div>
                    <a href="{{ route('dashboard.show', $latest) }}" class="btn btn-sm" style="color:#FDBA74; border-color:rgba(249,115,22,0.3); background:rgba(249,115,22,0.08);">Buka Inspector Lengkap →</a>
                </div>

                <div id="feedList" class="feed-list"></div>
                <div id="emptyState" class="empty-feed" style="display:none;">
                    <h3>Tidak ada hasil</h3>
                    <p>Filter atau pencarian tidak menemukan menfess yang cocok.</p>
                    <button class="btn-reset" id="resetFilters">Reset Filter</button>
                </div>
            </main>
        </div>
    @endif

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
@php
    $allTextsJson = [];
    if ($analyses->isNotEmpty()) {
        $res = $analyses->first()->result ?? [];
        $allTextsJson = $res['all_texts'] ?? [];
        if (empty($allTextsJson)) {
            $allTextsJson = array_merge($res['top_positive_texts'] ?? [], $res['top_negative_texts'] ?? []);
        }
    }
    // Fallback jika masih kosong: pakai summary counts sebagai placeholder
    if (empty($allTextsJson) && array_key_exists('sentiment', $res ?? [])) {
        $sent = $res['sentiment'] ?? [];
        $allTextsJson = [];
        foreach ($sent as $type => $count) {
            for ($i = 0; $i < min($count, 5); $i++) {
                $allTextsJson[] = [
                    'text' => $type . ' sample',
                    'sentiment' => $type,
                    'score' => $type === 'positive' ? 1 : ($type === 'negative' ? -1 : 0),
                ];
            }
        }
    }
@endphp
const ALL_TEXTS = @json($allTextsJson);
if (ALL_TEXTS.length === 0) {
    console.warn('[Menfess Inspector] Tidak ada data all_texts. Mengecek fallback top_positive_texts/top_negative_texts...');
}

function highlightText(text) {
    if (!text) return '';
    const safe = text.replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    const pos = ['bagus','keren','mantap','senang','suka','bahagia','nyaman','sehat'];
    const neg = ['jelek','buruk','parah','gila','ampas','kecewa','marah','benci'];
    let html = safe;
    for (const w of pos) html = html.replace(new RegExp('(^|[\\s\\W])'+w+'([\\s\\W]|$)','gi'), '$1<mark class="hl-pos">'+w+'</mark>$2');
    for (const w of neg) html = html.replace(new RegExp('(^|[\\s\\W])'+w+'([\\s\\W]|$)','gi'), '$1<mark class="hl-neg">'+w+'</mark>$2');
    return html;
}

function formatRelativeTime(iso) {
    if (!iso) return 'N/A';
    const d = new Date(iso);
    if (isNaN(d.getTime())) return 'N/A';
    const diff = Date.now() - d.getTime();
    if (diff < 3600000) return Math.floor(diff/60000)+' mnt';
    if (diff < 86400000) return Math.floor(diff/3600000)+' jam';
    return d.toLocaleDateString('id-ID',{day:'numeric',month:'short'});
}

let activeFilter='all', activeSearch='', activeSort='newest';

function currentItems() {
    let items = ALL_TEXTS.filter(t => {
        if (activeFilter!=='all' && t.sentiment!==activeFilter) return false;
        if (activeSearch && !t.text.toLowerCase().includes(activeSearch)) return false;
        return true;
    });
    if (activeSort==='newest') items.sort((a,b)=>(b.timestamp?new Date(b.timestamp).getTime():0)-(a.timestamp?new Date(a.timestamp).getTime():0));
    else if (activeSort==='score_desc') items.sort((a,b)=>b.score-a.score);
    else items.sort((a,b)=>a.score-b.score);
    return items;
}

function renderFeed() {
    const items = currentItems();
    document.getElementById('feedCount').textContent = items.length;
    const feed = document.getElementById('feedList');
    document.getElementById('emptyState').style.display = items.length===0?'block':'none';
    feed.innerHTML = '';
    items.slice(0,150).forEach(t => {
        const cls = t.sentiment==='positive'?'pos':(t.sentiment==='negative'?'neg':'neu');
        const sign = t.score>0?'+':';
        const card = document.createElement('div');
        card.className = 'feed-card';
        card.innerHTML = `
            <div class="feed-meta">
                <span class="feed-time">${formatRelativeTime(t.timestamp)}</span>
                <span class="feed-badge ${cls}"><span>●</span> ${t.sentiment.charAt(0).toUpperCase()+t.sentiment.slice(1)} <span class="score">${sign}${t.score}</span></span>
            </div>
            <div class="feed-body">${highlightText(t.text)}</div>
            ${t.likes?`<div class="feed-footer">❤️ ${t.likes} likes ${t.is_comment?'• komentar':''}</div>`:''}
        `;
        feed.appendChild(card);
    });
}

// Donut
const donutCtx = document.getElementById('sentimentDonut').getContext('2d');
new Chart(donutCtx, {
    type:'doughnut',
    data:{labels:['Positif','Netral','Negatif'],datasets:[{data:[
        {{ $latestSentiment['positive'] ?? 0 }},
        {{ $latestSentiment['neutral'] ?? 0 }},
        {{ $latestSentiment['negative'] ?? 0 }},
    ],backgroundColor:['#34D399','#94A3B8','#FB7185'],borderWidth:0,hoverOffset:4}]},
    options:{responsive:true,maintainAspectRatio:false,cutout:'70%',
        plugins:{legend:{position:'bottom',labels:{color:'#A1A1AA',font:{size:11}}}},
        onClick:(e,els)=>{if(els.length>0){activeFilter=['positive','neutral','negative'][els[0]];updateChips();renderFeed();}}
    }
});

function updateChips(){document.querySelectorAll('#filterChips .chip').forEach(c=>c.classList.toggle('active',c.dataset.filter===activeFilter));}

document.querySelectorAll('#filterChips .chip').forEach(c=>c.addEventListener('click',()=>{activeFilter=c.dataset.filter;updateChips();renderFeed();}));
document.getElementById('searchInput').addEventListener('input',e=>{activeSearch=e.target.value.trim().toLowerCase();renderFeed();});
document.getElementById('sortSelect').addEventListener('change',e=>{activeSort=e.target.value;renderFeed();});
document.getElementById('resetFilters').addEventListener('click',()=>{activeFilter='all';activeSearch='';activeSort='newest';document.getElementById('searchInput').value='';document.getElementById('sortSelect').value='newest';updateChips();renderFeed();});
renderFeed();
</script>
@endpush
@endsection