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
    .split { display:grid; grid-template-columns: 360px minmax(0, 1fr); gap: 20px; align-items: stretch; margin-bottom: 20px; }
    .split > .left-panel { display: flex; flex-direction: column; gap: 14px; height: 100%; }
    .split > .left-panel > .panel:last-child { flex: 1; }
    @media (max-width: 1024px) { .split { grid-template-columns: 1fr; } }

    .three-col-layout {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 20px;
        align-items: stretch;
        margin-bottom: 20px;
    }
    .three-col-layout > .panel {
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    .three-col-layout > .panel {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }
    @keyframes spin { to { transform: rotate(360deg); } }
    
    @media (max-width: 1280px) {
        .three-col-layout {
            grid-template-columns: 1fr;
            gap: 20px;
        }
    }

    /* AI Insight Panel */
    .ai-insight-panel {
        background: linear-gradient(135deg, rgba(249,115,22,0.06) 0%, rgba(249,115,22,0.02) 100%);
        border: 1px solid rgba(249,115,22,0.25);
        border-radius: 1rem;
        padding: 1.25rem;
        margin-bottom: 20px;
    }
    .ai-insight-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1rem;
        gap: 1rem;
        flex-wrap: wrap;
    }
    .ai-insight-title {
        font-size: 0.9rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .ai-insight-title .badge {
        font-size: 0.7rem;
        background: rgba(249,115,22,0.15);
        border: 1px solid rgba(249,115,22,0.3);
        color: #FDBA74;
        padding: 3px 8px;
        border-radius: 6px;
    }
    .btn-ai-generate {
        background: var(--brand);
        border: 1px solid var(--brand);
        color: #fff;
        padding: 0.5rem 1rem;
        border-radius: 0.5rem;
        font-size: 0.85rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s ease;
        display: flex;
        align-items: center;
        gap: 0.4rem;
    }
    .btn-ai-generate:hover {
        background: #ea6c0a;
    }
    .btn-ai-generate:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
    .ai-narrative {
        background: #0f0f12;
        border: 1px solid #3f3f46;
        border-radius: 0.75rem;
        padding: 1rem 1.25rem;
        font-size: 0.9rem;
        line-height: 1.7;
        color: #E4E4E7;
        min-height: 80px;
    }
    .ai-narrative.loading::after {
        content: 'Generating...';
        color: #52525b;
        font-style: italic;
    }
    .ai-narrative.error {
        border-color: #F43F5E;
        background: rgba(244,63,94,0.05);
        color: #FDA4AF;
    }
    .left-panel { display:flex; flex-direction:column; gap:14px; }
    /* Tinggi kolom kiri di-stretch di CSS .split; di sini hanya memastikan last-child
       (Distribusi/donut) menyerap sisa ruang vertikal, sementara Telemetry & Pulse
       tetap tinggi natural dan content-nya rata atas (bukan center). */

    /* Panel & padding untuk konsistensi UI */
    .panel { background: #111114; border: 1px solid #3f3f46; border-radius: 1rem; }
    .panel-pad { padding: 0.85rem; }
    .truncate { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

    .panel-title { font-size: 0.875rem; font-weight: 600; margin-bottom: 14px; display: flex; justify-content: space-between; align-items: center; }
    .panel-title span { color: var(--muted); font-weight: 500; font-size: 0.8rem; }

    .pulse-bar { width: 100%; height: 10px; border-radius: 999px; overflow: hidden; display: flex; background: #1f1f23; }
    .pulse-seg { height: 100%; }
    .pulse-legend { display: flex; gap: 14px; margin-top: 10px; flex-wrap: wrap; font-size: 0.75rem; color: var(--muted); }
    .pulse-legend .dot { display:inline-block; width:8px; height:8px; border-radius:50%; margin-right:6px; vertical-align:middle; }

    .donut-wrap { position: relative; height: 200px; display: flex; align-items: center; justify-content: center; }
    .donut-wrap svg path { transition: opacity 0.2s ease; }
    .donut-wrap svg path:hover { opacity: 0.85; cursor: pointer; }
    .donut-center { position:absolute; inset:0; display:flex; flex-direction:column; align-items:center; justify-content:center; pointer-events:none; }
    .donut-center .num { font-size: 28px; font-weight: 700; }
    .donut-center .lbl { font-size: 0.7rem; color: var(--muted); text-transform: uppercase; letter-spacing: .06em; }

    /* Topik & Sentimen chart */
    .topic-chart { display: none; flex-direction: column; gap: 12px; margin-top: 12px; }
    .topic-legend { display: flex; gap: 12px; flex-wrap: wrap; font-size: 11px; color: var(--muted); margin-bottom: 2px; }
    .topic-legend span { display: inline-flex; align-items: center; gap: 5px; }
    .topic-legend i { width: 9px; height: 9px; border-radius: 3px; display: inline-block; }
    .trow { display: grid; grid-template-columns: 104px 1fr 40px; gap: 12px; align-items: center; cursor: pointer; padding: 6px; border: 1px solid transparent; border-radius: 8px; transition: all .15s ease; }
    .trow:hover { background: rgba(255,255,255,0.03); }
    .trow .tlabel { font-size: 0.8rem; font-weight: 600; color: var(--text); display: flex; align-items: center; gap: 8px; }
    .trow .tlabel i { width: 9px; height: 9px; border-radius: 3px; display: inline-block; flex: none; }
    .trow .tbar { height: 14px; background: #1f1f23; border-radius: 999px; overflow: hidden; display: flex; min-width: 0; }
    .trow .tbar div { height: 100%; transition: width .3s ease; }
    .trow .tcount { font-size: 0.75rem; color: var(--muted); font-family: 'JetBrains Mono', monospace; text-align: right; }
    .trow.active { border-color: rgba(249,115,22,0.5); background: rgba(249,115,22,0.06); }
    .trow.active .tcount { color: var(--text); }
    .trow.active .tlabel { color: #FDBA74; }

    /* Tooltip hover */
    .trow { position: relative; }
    .trow .ttip {
        position: absolute; left: 50%; bottom: calc(100% + 8px); transform: translate(-50%, 6px);
        background: #18181B; border: 1px solid var(--border); border-radius: 10px; padding: 10px 12px;
        width: 220px; box-shadow: 0 10px 30px rgba(0,0,0,.45); z-index: 30;
        opacity: 0; visibility: hidden; pointer-events: none;
        transition: opacity .18s ease, transform .18s ease, visibility .18s;
    }
    .trow:hover .ttip { opacity: 1; visibility: visible; transform: translate(-50%, 0); }
    .trow .ttip::after { content: ''; position: absolute; top: 100%; left: 50%; transform: translateX(-50%); border: 6px solid transparent; border-top-color: var(--border); }
    .ttip-head { display: flex; align-items: center; gap: 7px; font-size: 0.8rem; font-weight: 700; margin-bottom: 7px; }
    .ttip-head i { width: 9px; height: 9px; border-radius: 3px; }
    .ttip-head .ttip-total { margin-left: auto; color: var(--muted); font-family: 'JetBrains Mono', monospace; font-size: 0.72rem; }
    .ttip-stats { display: flex; flex-direction: column; gap: 4px; }
    .ttip-stat { display: flex; align-items: center; gap: 7px; font-size: 0.72rem; color: var(--muted); }
    .ttip-stat i { width: 8px; height: 8px; border-radius: 50%; flex: none; }
    .ttip-stat b { margin-left: auto; color: var(--text); font-family: 'JetBrains Mono', monospace; font-weight: 600; }
    .ttip-dominant { margin-top: 8px; padding-top: 8px; border-top: 1px solid var(--border); font-size: 0.7rem; color: var(--muted); }
    .ttip-dominant b { color: var(--text); font-weight: 600; }
    .ttip-hint { margin-top: 6px; font-size: 0.66rem; color: var(--accent); font-weight: 500; }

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
    .chip.active.fas { color: #FBBF24; border-color: rgba(251,191,36,0.4); background: rgba(251,191,36,0.08); }
    .chip.active.aku { color: #34D399; border-color: rgba(52,211,153,0.4); background: rgba(52,211,153,0.08); }
    .chip.active.cur { color: #FB7185; border-color: rgba(251,113,133,0.4); background: rgba(251,113,133,0.08); }
    .chip.active.inf { color: #F97316; border-color: rgba(249,115,22,0.4); background: rgba(249,115,22,0.08); }
    .chip.active.umm { color: var(--muted); border-color: #52525b; background: #27272A; }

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
    
    /* Feed panel wrapper with clear scrollbar */
    .feed-panel {
        background: #111114;
        border: 1px solid #3f3f46;
        border-radius: 1rem;
        padding: 0.85rem;
        display: flex;
        flex-direction: column;
        min-height: 0;
        max-height: 90vh;
    }
    .feed-section {
        display: flex;
        flex-direction: column;
        gap: 10px;
        flex: 1;
    }
    .feed-scroll-container {
        max-height: 60vh;
        overflow-y: auto;
        padding-right: 4px;
        flex: 1;
    }
    .feed-scroll-container::-webkit-scrollbar {
        width: 8px;
        background: transparent;
    }
    .feed-scroll-container::-webkit-scrollbar-thumb {
        background: #3f3f46;
        border-radius: 999px;
    }
    .feed-scroll-container::-webkit-scrollbar-thumb:hover {
        background: #52525b;
    }
    .feed-scroll-container {
        scrollbar-width: thin;
        scrollbar-color: #3f3f46 transparent;
    }

    .feed-card {
        background: var(--surface); border: 1px solid var(--border); border-radius: 12px;
        padding: 12px 14px; transition: all .15s ease;
    }
    .feed-card:hover { background: var(--surface-hover); border-color: #3f3f46; transform: translateY(-1px); }
    .feed-meta { display:flex; justify-content:space-between; align-items:flex-start; gap:8px; margin-bottom: 6px; flex-wrap:wrap; }
    .feed-time { font-size: 0.7rem; color: var(--muted); }
    .feed-badge {
        display:inline-flex; align-items:center; gap:8px; padding: 4px 10px; border-radius: 999px;
        font-size: 0.7rem; font-weight: 700;
    }
    .feed-badge.pos { color: var(--pos); background: var(--pos-bg); border: 1px solid var(--pos-border); }
    .feed-badge.neu { color: var(--neu); background: var(--neu-bg); border: 1px solid rgba(148,163,184,0.25); }
    .feed-badge.neg { color: var(--neg); background: var(--neg-bg); border: 1px solid var(--neg-border); }
    .feed-badge .score { font-family: 'JetBrains Mono', monospace; font-weight: 600; }
    .topic-badge {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 4px 10px; border-radius: 999px;
        font-size: 0.7rem; font-weight: 700;
        background: #18181B; border: 1px solid var(--border); color: var(--muted);
    }
    .topic-badge[data-topic="fasilitas"] { color: #FBBF24; border-color: rgba(251,191,36,0.3); background: rgba(251,191,36,0.08); }
    .topic-badge[data-topic="akademik"] { color: #34D399; border-color: rgba(52,211,153,0.3); background: rgba(52,211,153,0.08); }
    .topic-badge[data-topic="curhat"] { color: #FB7185; border-color: rgba(251,113,133,0.3); background: rgba(251,113,133,0.08); }
    .topic-badge[data-topic="info"] { color: #F97316; border-color: rgba(249,115,22,0.3); background: rgba(249,115,22,0.08); }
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
            <aside class="left-panel">
                <!-- Telemetry -->
                <div class="panel panel-pad">
                    <div class="panel-title">Telemetry</div>
                    <div style="display:flex; align-items:center; gap:8px; padding:8px 14px; border-radius:999px; background: rgba(249,115,22,0.08); border:1px solid rgba(249,115,22,0.25); width:fit-content; max-width: 100%; overflow:hidden;">
                        <span style="width:6px;height:6px;border-radius:50%;background:#F97316;box-shadow:0 0 6px #F97316; flex-shrink:0;"></span>
                        <span class="mono" style="font-size:0.75rem; color:#FDBA74; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                            ⚡ {{ number_format($latestSummary['total_posts'] ?? 0) }} posts • {{ $executionTimeMs }} ms
                        </span>
                    </div>
                    <div style="margin-top: 12px; font-size: 0.8rem; color: var(--muted);">
                        Dataset: <strong style="color: var(--text);">{{ Str::limit($latest->dataset_name, 20) }}</strong>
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
                        <span><span class="dot" style="background:#34D399;"></span>{{ number_format($latestSentiment['positive'] ?? 0) }} pos</span>
                        <span><span class="dot" style="background:#94A3B8;"></span>{{ number_format($latestSentiment['neutral'] ?? 0) }} net</span>
                        <span><span class="dot" style="background:#FB7185;"></span>{{ number_format($latestSentiment['negative'] ?? 0) }} neg</span>
                    </div>
                    <div style="font-size:0.7rem; color:#52525b; margin-top:8px;">📊 <strong>Distribusi:</strong> Proporsi semua teks per kategori sentimen. Semakin lebar segmen, semakin banyak teks dalam kategori tersebut.</div>
                </div>

                <!-- Donut Chart -->
                <div class="panel panel-pad">
                    <div class="panel-title">Distribusi <span class="muted">klik segmen untuk filter</span></div>
                    <div class="donut-wrap" id="sentimentDonutWrap" style="height: 180px;">
                        <div class="donut-center">
                            <div class="num mono">{{ number_format($totalSent) }}</div>
                            <div class="lbl">Total Teks</div>
                        </div>
                    </div>
                    <div style="font-size:0.7rem; color:#52525b; margin-top:8px;">🍩 <strong>Segmen donut = proporsi sentimen.</strong> Klik segmen warna pada donut untuk langsung memfilter daftar feed.</div>
                </div>

            </aside>

            <!-- RIGHT PANEL: Social Feed Stream -->
            <main class="feed-panel">
                <div class="feed-section">
                    <div class="feed-header">
                        <div>
                            <h2 class="feed-title">Social Feed Stream</h2>
                            <div class="feed-count"><span id="feedCount">0</span> item ditampilkan</div>
                        </div>
                        <div style="display:flex; gap:8px; flex-wrap:wrap;">
                            <a href="{{ route('dashboard.show', $latest) }}" class="btn btn-sm" style="color:#FDBA74; border-color:rgba(249,115,22,0.3); background:rgba(249,115,22,0.08);">Buka Inspector Lengkap →</a>
                            <button id="exportReportBtn" class="btn btn-sm" style="color:var(--text); border-color:var(--border); background:var(--surface-hover);" title="Ekspor laporan lengkap (PDF / Print)">⬇ Ekspor Laporan</button>
                        </div>
                    </div>
                    
                    <div class="feed-scroll-container">
                        <div id="feedList" class="feed-list"></div>
                        <div id="emptyState" class="empty-feed" style="display:none;">
                            <h3>Tidak ada hasil</h3>
                            <p>Filter atau pencarian tidak menemukan menfess yang cocok.</p>
                            <button class="btn-reset" id="resetFilters">Reset Filter</button>
                        </div>
                    </div>
                </div>
            </main>
        </div>

        <!-- Sentiment Trend Line Chart (FULL-WIDE, spans entire dashboard width) -->
        <div class="panel panel-pad" style="margin-bottom: 20px; position: relative;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px; flex-wrap:wrap; gap:8px;">
                <div>
                    <div class="panel-title" style="margin-bottom:2px;">📈 Tren Harian Sentimen</div>
                    <div style="font-size:0.75rem; color:var(--muted);">Setiap titik = jumlah teks (post + komentar) per sentimen pada tanggal tersebut. Hover titik untuk detail lengkap.</div>
                </div>
                <div style="display:flex; gap:16px; font-size:0.75rem; color:var(--muted); flex-wrap:wrap;">
                    <span style="display:flex; align-items:center; gap:6px;"><span style="width:8px;height:8px;border-radius:50%;background:#34D399;display:inline-block;"></span> Positif</span>
                    <span style="display:flex; align-items:center; gap:6px;"><span style="width:8px;height:8px;border-radius:50%;background:#94A3B8;display:inline-block;"></span> Netral</span>
                    <span style="display:flex; align-items:center; gap:6px;"><span style="width:8px;height:8px;border-radius:50%;background:#FB7185;display:inline-block;"></span> Negatif</span>
                </div>
            </div>
            <div id="trendChart" style="height:220px; width:100%; position:relative; background:#0f0f12; border-radius:8px; border:1px solid #27272A; overflow:hidden;"></div>
            <div style="margin-top:8px; font-size:0.7rem; color:#52525b; display:flex; gap:16px; flex-wrap:wrap;">
                <span>📅 Sumbu X = Tanggal</span>
                <span>📊 Sumbu Y = Jumlah teks harian</span>
                <span>● Titik = volume teks 1 sentimen pada hari itu</span>
                <span>┄ Garis putus-putus = garis bantu saat hover</span>
            </div>
            <div id="trendTooltip" style="position:absolute; display:none; background:#18181b; border:1px solid #3f3f46; padding:8px 12px; border-radius:6px; font-size:0.75rem; color:#f4f4f5; pointer-events:none; z-index:50; box-shadow:0 4px 12px rgba(0,0,0,0.5);"></div>
        </div>

        <!-- AI Insight: Penjelasan naratif dari Groq API -->
        <div class="ai-insight-panel">
            <div class="ai-insight-header">
                <div class="ai-insight-title">
                    🤖 Insight AI
                    <span class="badge">gpt-oss-120b</span>
                </div>
                <div style="display:flex; gap:8px;">
                    <button id="aiCopyBtn" class="btn-ai-generate" style="background:#27272A; border-color:#3f3f46; display:none;" title="Salin Narasi">📋 Salin</button>
                    <button id="aiGenerateBtn" class="btn-ai-generate">Jelaskan dengan AI</button>
                </div>
            </div>
            <div id="aiNarrative" class="ai-narrative">
                Klik tombol di atas untuk mendapatkan penjelasan naratif dari hasil analisis. AI akan merangkum sentimen, topik utama, dan kutipan teks dalam bahasa yang mudah dipahami.
            </div>
        </div>

        <!-- Tiga section sejajar penuh di bawah (nggak bisa tabrakan dengan feed) -->
        <div class="three-col-layout">
            <div class="panel panel-pad">
                <div class="panel-title">Topik & Sentimen <span class="muted">klik baris</span></div>
                <div id="topicChart" class="topic-chart"></div>
            </div>

            <div class="panel panel-pad">
                <div class="panel-title">Filter & Pencarian</div>
                <div class="chips" id="filterChips">
                    <button class="chip active" data-filter="all">Semua</button>
                    <button class="chip pos" data-filter="positive">Positif</button>
                    <button class="chip neu" data-filter="neutral">Netral</button>
                    <button class="chip neg" data-filter="negative">Negatif</button>
                </div>
                <div class="chips" id="topicChips" style="margin-top: 10px;">
                    <button class="chip fas" data-topic="fasilitas">Fasilitas</button>
                    <button class="chip aku" data-topic="akademik">Akademik</button>
                    <button class="chip cur" data-topic="curhat">Curhat</button>
                    <button class="chip inf" data-topic="info">Info</button>
                    <button class="chip umm" data-topic="umum">Lainnya</button>
                </div>
                <div class="controls-row">
                    <input type="text" id="searchInput" class="search-input" placeholder="Cari..." />
                    <select id="sortSelect" class="sort-select">
                        <option value="newest">Terbaru</option>
                        <option value="score_desc">Skor Tertinggi</option>
                        <option value="score_asc">Skor Terendah</option>
                    </select>
                </div>
            </div>

            <div class="panel panel-pad">
                <div class="panel-title">Top Keywords</div>
                <div style="display:flex; flex-wrap:wrap; gap:6px; overflow-y:auto; max-height:220px; padding-right:4px;">
                    @forelse($latestKeywords->take(12) as $kw)
                        <span style="padding:5px 10px; border-radius:999px; background:#18181B; border:1px solid #27272A; font-size:0.75rem; color:#D4D4D8;">
                            {{ $kw['word'] }} <span class="mono" style="color:#71717A;">{{ $kw['count'] }}</span>
                        </span>
                    @empty
                        <span class="muted" style="font-size:0.8rem;">Tidak ada keyword.</span>
                    @endforelse
                </div>
            </div>
        </div>
    @endif

@push('scripts')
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
@endphp
const ALL_TEXTS = @json($allTextsJson);
const SENTIMENT_VALUES = {
    positive: {{ $latestSentiment['positive'] ?? 0 }},
    neutral: {{ $latestSentiment['neutral'] ?? 0 }},
    negative: {{ $latestSentiment['negative'] ?? 0 }},
};

let activeFilter = 'all', activeSearch = '', activeSort = 'newest', activeTopic = '';

function escapeHtml(str) {
    return (str ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
}

function highlightText(text) {
    if (!text) return '';
    const safe = escapeHtml(text);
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

function currentItems() {
    let items = ALL_TEXTS.filter(t => {
        if (activeFilter !== 'all' && t.sentiment !== activeFilter) return false;
        if (activeTopic && t.topic !== activeTopic) return false;
        if (activeSearch && !t.text.toLowerCase().includes(activeSearch)) return false;
        return true;
    });
    if (activeSort === 'newest') items.sort((a,b)=>(b.timestamp?new Date(b.timestamp).getTime():0)-(a.timestamp?new Date(a.timestamp).getTime():0));
    else if (activeSort === 'score_desc') items.sort((a,b)=>b.score-a.score);
    else items.sort((a,b)=>a.score-b.score);
    return items;
}

function renderFeed() {
    const items = currentItems();
    document.getElementById('feedCount').textContent = items.length;
    const feed = document.getElementById('feedList');
    document.getElementById('emptyState').style.display = items.length === 0 ? 'block' : 'none';
    feed.innerHTML = '';
    items.slice(0,150).forEach(t => {
        const cls = t.sentiment==='positive'?'pos':(t.sentiment==='negative'?'neg':'neu');
        const sign = t.score>0?'+':(t.score<0?'-':'');
        const card = document.createElement('div');
        card.className = 'feed-card';
        card.innerHTML = `
            <div class="feed-meta">
                <span class="feed-time">${formatRelativeTime(t.timestamp)}</span>
                <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
                    ${t.topic ? `<span class="topic-badge" data-topic="${t.topic}">${t.topic.charAt(0).toUpperCase()+t.topic.slice(1)}</span>` : ''}
                    <span class="feed-badge ${cls}"><span>●</span> ${t.sentiment.charAt(0).toUpperCase()+t.sentiment.slice(1)} <span class="score">${sign}${t.score}</span></span>
                </div>
            </div>
            <div class="feed-body">${highlightText(t.text)}</div>
            ${t.likes?`<div class="feed-footer">❤️ ${t.likes} likes ${t.is_comment?'• komentar':''}</div>`:''}
        `;
        feed.appendChild(card);
    });
}

// Donut chart using SVG (no external library needed)
function renderDonut() {
    const total = SENTIMENT_VALUES.positive + SENTIMENT_VALUES.neutral + SENTIMENT_VALUES.negative;
    const donutWrap = document.getElementById('sentimentDonutWrap');
    const svgNS = 'http://www.w3.org/2000/svg';
    const size = 180;
    const outerR = 80, innerR = 52;
    const cx = size/2, cy = size/2;

    const svg = document.createElementNS(svgNS, 'svg');
    svg.setAttribute('viewBox', `0 0 ${size} ${size}`);
    svg.setAttribute('width', size);
    svg.setAttribute('height', size);
    svg.style.display = 'block';
    svg.style.margin = '0 auto';

    const segments = [
        { label: 'Positif', value: SENTIMENT_VALUES.positive, color: '#34D399', key: 'positive' },
        { label: 'Netral', value: SENTIMENT_VALUES.neutral, color: '#94A3B8', key: 'neutral' },
        { label: 'Negatif', value: SENTIMENT_VALUES.negative, color: '#FB7185', key: 'negative' },
    ];

    let startAngle = 0;
    segments.forEach(seg => {
        if (total === 0 || seg.value === 0) return;
        const sweep = (seg.value / total) * 360;
        const endAngle = startAngle + sweep;

        // For a full circle when only one segment has value
        let pathData;
        if (sweep >= 359.9) {
            pathData = `M ${cx} ${cy-outerR} A ${outerR} ${outerR} 0 1 1 ${cx-0.1} ${cy-outerR} Z M ${cx} ${cy-innerR} A ${innerR} ${innerR} 0 1 0 ${cx-0.1} ${cy-innerR} Z`;
        } else {
            const polar = (r, a) => {
                const rad = (a - 90) * Math.PI / 180;
                return [cx + r * Math.cos(rad), cy + r * Math.sin(rad)];
            };
            const [osx, osy] = polar(outerR, startAngle);
            const [oex, oey] = polar(outerR, endAngle);
            const [isx, isy] = polar(innerR, endAngle);
            const [iex, iey] = polar(innerR, startAngle);
            const largeArc = sweep > 180 ? 1 : 0;
            pathData = `M ${osx} ${osy} A ${outerR} ${outerR} 0 ${largeArc} 1 ${oex} ${oey} L ${isx} ${isy} A ${innerR} ${innerR} 0 ${largeArc} 0 ${iex} ${iey} Z`;
        }

        const path = document.createElementNS(svgNS, 'path');
        path.setAttribute('d', pathData);
        path.setAttribute('fill', seg.color);
        path.setAttribute('data-key', seg.key);
        path.style.cursor = 'pointer';
        path.style.transition = 'opacity 0.2s ease, filter 0.2s ease';
        path.addEventListener('mouseenter', () => { path.style.filter = 'brightness(1.2)'; });
        path.addEventListener('mouseleave', () => { path.style.filter = ''; });
        path.addEventListener('click', () => {
            activeFilter = seg.key;
            updateChips();
            renderFeed();
        });
        svg.appendChild(path);
        startAngle = endAngle;
    });

    donutWrap.appendChild(svg);
}

function updateChips() {
    document.querySelectorAll('#filterChips .chip').forEach(c => c.classList.toggle('active', c.dataset.filter === activeFilter));
}

document.querySelectorAll('#filterChips .chip').forEach(c => c.addEventListener('click', () => {
    activeFilter = c.dataset.filter;
    updateChips();
    renderFeed();
}));

document.querySelectorAll('#topicChips .chip').forEach(c => c.addEventListener('click', () => {
    const topic = c.dataset.topic;
    // toggle: click same topic again = clear
    activeTopic = (activeTopic === topic) ? '' : topic;
    syncTopicUI();
    renderFeed();
}));

document.getElementById('searchInput').addEventListener('input', e => {
    activeSearch = e.target.value.trim().toLowerCase();
    renderFeed();
});

document.getElementById('sortSelect').addEventListener('change', e => {
    activeSort = e.target.value;
    renderFeed();
});

document.getElementById('resetFilters').addEventListener('click', () => {
    activeFilter = 'all';
    activeSearch = '';
    activeSort = 'newest';
    activeTopic = '';
    document.getElementById('searchInput').value = '';
    document.getElementById('sortSelect').value = 'newest';
    syncTopicUI();
    updateChips();
    renderFeed();
});

const TOPIC_COLORS = {
    fasilitas: '#FBBF24',
    akademik: '#34D399',
    curhat: '#FB7185',
    info: '#F97316',
    umum: '#A1A1AA'
};

function renderTopicChart() {
    const counts = {};
    for (const t of ALL_TEXTS) {
        const k = t.topic || 'umum';
        (counts[k] ??= {positive:0, neutral:0, negative:0, total:0});
        if (t.sentiment === 'positive') counts[k].positive++;
        else if (t.sentiment === 'negative') counts[k].negative++;
        else counts[k].neutral++;
        counts[k].total++;
    }
    const rows = ['fasilitas','akademik','curhat','info','umum'].filter(k => counts[k] != null).sort((a,b)=>counts[b].total - counts[a].total);
    const wrap = document.getElementById('topicChart');
    if (rows.length > 0) wrap.style.display = 'block';

    // Legenda: warna sentimen (pengisian bar)
    const legend = `<div class="topic-legend">
        <span><i style="background:#34D399"></i>Positif</span>
        <span><i style="background:#94A3B8"></i>Netral</span>
        <span><i style="background:#FB7185"></i>Negatif</span>
    </div>`;

    wrap.innerHTML = legend + rows.map(k => {
        const c = counts[k] ?? {positive:0,neutral:0,negative:0,total:0};
        const total = c.total || 1;
        const segPos = Math.round(c.positive/total*100);
        const segNeu = Math.round(c.neutral/total*100);
        // Bar = segmented divs (sentimen), dot label = warna topik
        return `<div class="trow" data-topic="${k}">
            <div class="tlabel"><i style="background:${TOPIC_COLORS[k] || '#A1A1AA'}"></i>${TOPIC_LABELS[k] || k}</div>
            <div class="tbar">
                <div style="width:${segPos}%; background:#34D399;"></div>
                <div style="width:${segNeu}%; background:#94A3B8;"></div>
                <div style="width:${100-segPos-segNeu}%; background:#FB7185;"></div>
            </div>
            <div class="tcount mono">${c.total}</div>
            <div class="ttip">
                <div class="ttip-head"><i style="background:${TOPIC_COLORS[k] || '#A1A1AA'}"></i>${TOPIC_LABELS[k] || k} — ${c.total} teks</div>
                <div class="ttip-stat"><i style="background:#34D399"></i> Positif ${c.positive} <span style="margin-left:auto">${Math.round(c.positive/c.total*100)}%</span></div>
                <div class="ttip-stat"><i style="background:#94A3B8"></i> Netral ${c.neutral} <span style="margin-left:auto">${Math.round(c.neutral/c.total*100)}%</span></div>
                <div class="ttip-stat"><i style="background:#FB7185"></i> Negatif ${c.negative} <span style="margin-left:auto">${Math.round(c.negative/c.total*100)}%</span></div>
                <div class="ttip-dominant">Sentimen dominan: <b>${c.positive > c.negative && c.positive >= c.neutral ? 'Positif' : c.negative > c.positive && c.negative >= c.neutral ? 'Negatif' : 'Netral'}</b></div>
                <div class="ttip-hint">Klik baris untuk memfilter feed</div>
            </div>
        </div>`;
    }).join('') + '<div style="font-size:10px;color:var(--muted)">Dot = topik · Bar = komposisi sentimen · Klik baris untuk memfilter feed</div>';
    wrap.querySelectorAll('.trow').forEach(r => r.addEventListener('click', () => {
        const k = r.dataset.topic;
        activeTopic = (activeTopic === k) ? '' : k;
        syncTopicUI();
        renderFeed();
    }));
    syncTopicUI();
}

function syncTopicUI() {
    document.querySelectorAll('#topicChips .chip').forEach(x => x.classList.toggle('active', x.dataset.topic === activeTopic));
    document.querySelectorAll('#topicChart .trow').forEach(x => x.classList.toggle('active', x.dataset.topic === activeTopic));
}

const TOPIC_LABELS = {
    fasilitas: 'Fasilitas',
    akademik: 'Akademik',
    curhat: 'Curhat',
    info: 'Info',
    umum: 'Lainnya'
};

// AI Insight button
const aiGenerateBtn = document.getElementById('aiGenerateBtn');
const aiCopyBtn = document.getElementById('aiCopyBtn');
const aiNarrative = document.getElementById('aiNarrative');

aiCopyBtn.addEventListener('click', () => {
    const text = aiNarrative.innerText;
    navigator.clipboard.writeText(text).then(() => {
        const orig = aiCopyBtn.textContent;
        aiCopyBtn.textContent = '✓ Tersalin!';
        setTimeout(() => aiCopyBtn.textContent = orig, 2000);
    });
});

aiGenerateBtn.addEventListener('click', async () => {
    aiGenerateBtn.disabled = true;
    aiGenerateBtn.innerHTML = '<span style="display:inline-block;width:12px;height:12px;border:2px solid rgba(255,255,255,0.3);border-top-color:#fff;border-radius:50%;animation:spin .6s linear infinite"></span> Generating...';
    aiNarrative.classList.remove('error');
    aiNarrative.innerHTML = '';
    aiNarrative.classList.add('loading');

    try {
        const res = await fetch('{{ route("dashboard.ai-insight") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({})
        });
        
        const contentType = res.headers.get('Content-Type');
        const data = await res.json();
        aiNarrative.classList.remove('loading');

        if (data.status === 'success' && data.narrative) {
            aiNarrative.innerHTML = data.narrative;
            aiCopyBtn.style.display = 'flex';
        } else {
            aiNarrative.classList.add('error');
            aiNarrative.textContent = data.narrative || data.message || 'Gagal memuat insight AI.';
        }
    } catch (e) {
        aiNarrative.classList.remove('loading');
        aiNarrative.classList.add('error');
        aiNarrative.textContent = 'Terjadi kesalahan saat menghubungi AI: ' + e.message;
    } finally {
        aiGenerateBtn.disabled = false;
        aiGenerateBtn.innerHTML = 'Jelaskan dengan AI';
    }
});

// Auto-generate AI insight on page load if narrative is placeholder
function autoGenerateAiInsight() {
    const placeholder = 'Klik tombol di atas untuk mendapatkan penjelasan naratif';
    if (aiNarrative.innerHTML.trim().startsWith(placeholder)) {
        aiGenerateBtn.click();
    }
}

window.addEventListener('load', autoGenerateAiInsight);

// Sentiment trend line chart (SVG, no library)
@php
    $latestTrend = $analyses->isNotEmpty() ? ($analyses->first()->result['sentiment_trend'] ?? []) : [];
@endphp
const TREND_DATA = @json($latestTrend);

// Export Report: open print-friendly window with full summary
document.getElementById('exportReportBtn').addEventListener('click', () => {
    const latest = @json($latest);
    const result = latest.result || {};
    const sentiment = result.sentiment || {};
    const summary = result.summary || {};
    const allTexts = result.all_texts || [];
    const aiNarrative = document.getElementById('aiNarrative')?.innerText || '';

    const pos = sentiment.positive || 0;
    const neu = sentiment.neutral || 0;
    const neg = sentiment.negative || 0;
    const totalS = Math.max(1, pos + neu + neg);
    const pct = v => (v / totalS * 100).toFixed(1);
    const topKw = result.top_keywords || [];
    const topPos = result.top_positive_texts || [];
    const topNeg = result.top_negative_texts || [];

    const reportHtml = `
        <html>
        <head>
            <title>Laporan Analisis - ${latest.dataset_name || 'Menfess'}</title>
            <style>
                body { font-family: 'Inter', system-ui, sans-serif; color: #0a0a0a; background: #fff; padding: 2rem; line-height: 1.6; }
                h1 { border-bottom: 2px solid #0a0a0a; padding-bottom: 0.5rem; }
                h2 { margin-top: 1.5rem; }
                .stat-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin: 1rem 0; }
                .stat-box { background: #f5f5f5; padding: 0.75rem; border-radius: 6px; text-align: center; }
                .stat-box .num { font-size: 1.5rem; font-weight: 700; }
                .stat-box .lbl { font-size: 0.75rem; color: #555; }
                .sentiment-bar { display: flex; height: 24px; border-radius: 99px; overflow: hidden; margin: 0.5rem 0; }
                .sentiment-bar div { height: 100%; display: flex; align-items: center; justify-content: center; font-size: 0.7rem; font-weight: 700; color: #fff; }
                .kws { display: flex; flex-wrap: wrap; gap: 6px; }
                .kws span { background: #f0f0f0; padding: 4px 10px; border-radius: 999px; font-size: 0.8rem; }
                @media print { .no-print { display: none; } }
            <\/style>
        <\/head>
        <body>
            <div class="no-print" style="margin-bottom:1rem;">
                <button onclick="window.print()" style="padding:8px 16px; border-radius:6px; border:1px solid #0a0a0a; background:#0a0a0a; color:#fff; cursor:pointer;">🖨 Print / Save PDF</button>
            </div>
            <h1>📊 Laporan Analisis Menfess</h1>
            <p style="color:#555;">Dataset: <strong>${latest.dataset_name || ''}</strong> • ${latest.created_at || ''}</p>
            ${aiNarrative ? '<div style="background:#FFF8F0; border-left:4px solid #F97316; padding:1rem; margin:1rem; "><strong>🤖 Insight AI:</strong><br>' + aiNarrative.replace(/\n/g, '<br>') + '</div>' : ''}
            <div class="stat-grid">
                <div class="stat-box"><div class="num">${summary.total_posts || 0}</div><div class="lbl">Posts</div></div>
                <div class="stat-box"><div class="num">${summary.total_comments || 0}</div><div class="lbl">Comments</div></div>
                <div class="stat-box"><div class="num">${summary.total_likes || 0}</div><div class="lbl">Total Likes</div></div>
                <div class="stat-box"><div class="num">${summary.avg_engagement_rate || 0}%</div><div class="lbl">Engagement</div></div>
            </div>
            <h2>Sentiment Analysis</h2>
            <div class="sentiment-bar">
                <div style="width:${pct(pos)}%; background:#10B981; min-width:32px;">${pos}</div>
                <div style="width:${pct(neu)}%; background:#94A3B8; min-width:32px;">${neu}</div>
                <div style="width:${pct(neg)}%; background:#F43F5E; min-width:32px;">${neg}</div>
            </div>
            <p><strong>Positif:</strong> ${pos} • <strong>Netral:</strong> ${neu} • <strong>Negatif:</strong> ${neg}</p>
            <h2>Top Keywords</h2>
            <div class="kws">
                ${topKw.map(k => `<span>${k.word || ''} <strong>(${k.count || 0})</strong></span>`).join('')}
            </div>
            <h2>Top Positive Quotes</h2>
            <ul>
                ${topPos.map(t => `<li>✅ ${t.text || ''} <em>(skor ${t.score || 0})</em></li>`).join('')}
            </ul>
            <h2>Top Negative Quotes</h2>
            <ul>
                ${topNeg.map(t => `<li>❌ ${t.text || ''} <em>(skor ${t.score || 0})</em></li>`).join('')}
            </ul>
            <p style="color:#888; font-size:0.8rem; margin-top:2rem; border-top:1px solid #ddd; padding-top:1rem;">
                Dilakukan otomatis oleh <strong>Menfess Inspector</strong> • ${new Date().toLocaleString('id-ID')}
            </p>
        <\/body>
        <\/html>
    `;
    const win = window.open('', '_blank', 'width=800,height=900');
    win.document.write(reportHtml);
    win.document.close();
});

function renderTrendChart() {
    const wrap = document.getElementById('trendChart');
    const tooltip = document.getElementById('trendTooltip');
    if (!wrap) return;

    // Use the panel's full width (parent .panel div) so the chart is truly full-wide
    const panelEl = wrap.parentElement;
    const W = Math.max(panelEl.offsetWidth || 900, 600);
    const H = 220;
    const pad = { top: 16, right: 16, bottom: 36, left: 40 };
    const svgNS = 'http://www.w3.org/2000/svg';

    if (!TREND_DATA || TREND_DATA.length === 0) {
        wrap.innerHTML = '<div style="display:flex;align-items:center;justify-content:center;height:100%;color:#52525b;font-size:0.75rem;">Tidak ada data tren</div>';
        return;
    }

    const maxVal = Math.max(...TREND_DATA.flatMap(d => [d.positive, d.neutral, d.negative]), 1);
    const innerW = W - pad.left - pad.right;
    const innerH = H - pad.top - pad.bottom;
    const xStep = TREND_DATA.length > 1 ? innerW / (TREND_DATA.length - 1) : 0;
    const xScale = idx => pad.left + (TREND_DATA.length > 1 ? idx * xStep : innerW / 2);
    const yScale = v => pad.top + innerH - (v / maxVal) * innerH;

    const series = [
        { key: 'positive', label: 'Positif', color: '#34D399' },
        { key: 'neutral',  label: 'Netral',  color: '#94A3B8' },
        { key: 'negative', label: 'Negatif', color: '#FB7185' },
    ];

    let svg = `<svg width="${W}" height="${H}" viewBox="0 0 ${W} ${H}" xmlns="${svgNS}" style="display:block;">`;

    // Horizontal grid lines & Y axis labels
    for (let i = 0; i <= 4; i++) {
        const val = Math.round(maxVal * (1 - i / 4));
        const gy = pad.top + (innerH * i) / 4;
        svg += `<line x1="${pad.left}" y1="${gy}" x2="${W - pad.right}" y2="${gy}" stroke="#27272A" stroke-width="1" stroke-dasharray="3 3"/>`;
        svg += `<text x="${pad.left - 6}" y="${gy + 3.5}" fill="#52525b" font-size="10" font-family="JetBrains Mono, monospace" text-anchor="end">${val}</text>`;
    }

    // Y axis label
    svg += `<text x="10" y="${H / 2}" fill="#52525b" font-size="9" font-family="Inter, sans-serif" text-anchor="middle" transform="rotate(-90 10 ${H / 2})">Jumlah teks</text>`;

    // X axis date labels (show all, but skip if too dense)
    const labelStep = TREND_DATA.length <= 14 ? 1 : Math.ceil(TREND_DATA.length / 10);
    TREND_DATA.forEach((d, idx) => {
        if (idx % labelStep !== 0 && idx !== TREND_DATA.length - 1) return;
        const x = xScale(idx);
        const label = (d.date || '').slice(5); // "MM-DD"
        svg += `<text x="${x.toFixed(1)}" y="${H - 8}" fill="#a1a1aa" font-size="10" font-family="JetBrains Mono, monospace" text-anchor="middle">${label}</text>`;
    });

    // X axis label
    svg += `<text x="${W / 2}" y="${H - 2}" fill="#52525b" font-size="9" font-family="Inter, sans-serif" text-anchor="middle">Tanggal</text>`;

    // Line paths
    series.forEach(s => {
        let pathD = '';
        TREND_DATA.forEach((d, idx) => {
            const x = xScale(idx);
            const y = yScale(d[s.key] || 0);
            pathD += (idx === 0 ? 'M' : 'L') + x.toFixed(1) + ' ' + y.toFixed(1);
        });
        svg += `<path d="${pathD}" fill="none" stroke="${s.color}" stroke-width="2.5" stroke-linejoin="round" stroke-linecap="round" opacity="0.9"/>`;
    });

    // Vertical hover guides (one per date)
    TREND_DATA.forEach((d, idx) => {
        const x = xScale(idx);
        svg += `<line class="hover-guide" data-idx="${idx}" x1="${x.toFixed(1)}" y1="${pad.top}" x2="${x.toFixed(1)}" y2="${H - pad.bottom}" stroke="#52525b" stroke-width="1" stroke-dasharray="2 2" opacity="0" style="transition:opacity 0.15s;"/>`;
    });

    // Data dots
    TREND_DATA.forEach((d, idx) => {
        const x = xScale(idx);
        series.forEach((s, sIdx) => {
            const y = yScale(d[s.key] || 0);
            svg += `<circle class="trend-dot" data-idx="${idx}" data-sidx="${sIdx}" data-date="${d.date}" data-series="${s.label}" data-val="${d[s.key] || 0}" data-color="${s.color}" cx="${x.toFixed(1)}" cy="${y.toFixed(1)}" r="4" fill="${s.color}" stroke="#0f0f12" stroke-width="1.5" style="cursor:pointer; transition:r 0.15s;"/>`;
        });
    });

    svg += '</svg>';
    wrap.innerHTML = svg;

    // Interactivity
    const dots = wrap.querySelectorAll('.trend-dot');
    const guides = wrap.querySelectorAll('.hover-guide');

    dots.forEach(dot => {
        dot.addEventListener('mouseenter', (e) => {
            const idx = parseInt(dot.getAttribute('data-idx'));
            const sIdx = parseInt(dot.getAttribute('data-sidx'));
            const date = dot.getAttribute('data-date');

            dot.setAttribute('r', '7');
            guides.forEach(g => {
                if (parseInt(g.getAttribute('data-idx')) === idx) g.style.opacity = '1';
            });

            const dayData = TREND_DATA[idx];
            tooltip.style.display = 'block';
            tooltip.innerHTML = `
                <div style="font-weight:600; margin-bottom:6px; color:#a1a1aa; font-size:0.8rem;">📅 ${date}</div>
                ${series.map((s, i) => `
                    <div style="display:flex; align-items:center; gap:8px; padding:2px 0; ${i === sIdx ? 'font-weight:600;' : ''}">
                        <span style="width:10px;height:10px;border-radius:50%;background:${s.color};display:inline-block;flex-shrink:0;"></span>
                        <span style="min-width:44px;">${s.label}</span>
                        <span style="font-family:'JetBrains Mono',monospace; color:${i === sIdx ? s.color : '#f4f4f5'}; font-weight:600;">${dayData[s.key] || 0} teks</span>
                    </div>
                `).join('')}
                <div style="font-size:0.65rem; color:#52525b; margin-top:6px; border-top:1px solid #27272A; padding-top:6px; max-width:180px;">
                    Setiap titik = jumlah teks <strong>ber-sentimen tersebut</strong> yang ditemukan pada tanggal ini.
                </div>
            `;
        });

        dot.addEventListener('mousemove', (e) => {
            const rect = panelEl.getBoundingClientRect();
            let x = e.clientX - rect.left + 14;
            let y = e.clientY - rect.top - 20;
            // Keep tooltip inside panel
            const ttW = 200;
            if (x + ttW > panelEl.offsetWidth) x = x - ttW - 28;
            tooltip.style.left = x + 'px';
            tooltip.style.top = y + 'px';
        });

        dot.addEventListener('mouseleave', () => {
            dot.setAttribute('r', '4');
            guides.forEach(g => g.style.opacity = '0');
            tooltip.style.display = 'none';
        });
    });
}

// Render everything
renderDonut();
renderFeed();
renderTopicChart();
renderTrendChart();
</script>
@endpush
@endsection