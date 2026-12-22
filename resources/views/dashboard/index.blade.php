@extends('layouts.app')

@section('title', 'Dashboard Menfess Sentiment')

@push('styles')
<style>
    :root {
        --bg-main: #0B0F19;
        --surface: rgba(17, 24, 39, 0.7);
        --border: rgba(255, 255, 255, 0.08);
        --text-main: #F8FAFC;
        --text-muted: #94A3B8;
        --brand: #F97316;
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
        padding: 4rem 1rem;
        color: var(--text-muted);
    }

    .empty-icon {
        font-size: 3.5rem;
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
        background: var(--brand);
        border-radius: 50%;
        box-shadow: 0 0 8px var(--brand);
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }

    .form-row {
        margin-bottom: 1rem;
    }

    .form-label {
        display: block;
        font-size: 0.875rem;
        font-weight: 600;
        margin-bottom: 0.35rem;
        color: var(--text-muted);
    }

    .form-input {
        width: 100%;
        max-width: 400px;
        padding: 0.625rem 0.875rem;
        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: 0.625rem;
        font-size: 0.95rem;
        font-family: inherit;
        color: var(--text-main);
        background: rgba(255, 255, 255, 0.03);
    }

    .form-input:focus {
        outline: none;
        border-color: var(--brand);
    }

    .btn {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.625rem 1.25rem;
        border-radius: 0.625rem;
        border: none;
        font-size: 0.95rem;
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
</style>
@endpush

@section('content')
<!-- Header -->
<header class="mb-8">
    <div class="container px-4 py-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight">Menfess Sentiment Engine</h1>
                <p class="text-sm text-muted">Upload dataset JSON/CSV dari Apify, proses dengan Rust Engine, dan lihat analisis sentimen secara instan.</p>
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

<div class="container max-w-7xl mx-auto px-4 pb-12">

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

    <div class="dashboard-grid">
        {{-- Kiri: Upload Zone --}}
        <div class="lg:w-1/3">
            <div class="glass-panel p-6 mb-6">
                <h2 class="text-lg font-semibold mb-4">Upload Dataset</h2>
                <p class="text-sm text-muted mb-6">Format: <code class="bg-white/10 px-1.5 py-0.5 rounded text-xs">.json</code> atau <code class="bg-white/10 px-1.5 py-0.5 rounded text-xs">.csv</code> hasil scraping Apify. Maksimal 5 MB.</p>

                <form action="{{ route('dashboard.process') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-row">
                        <label class="form-label">Pilih File Dataset</label>
                        <div class="upload-zone" onclick="this.querySelector('input[type=file]').click()">
                            <span class="upload-icon">📁</span>
                            <span class="upload-title">Klik untuk memilih file</span>
                            <span class="upload-subtitle">Atau drag &amp; drop file di sini</span>
                            <input type="file" name="dataset" class="hidden" accept=".json,.csv" required>
                        </div>
                        <p class="text-xs text-muted mt-2">File akan dikirim ke Rust Engine untuk analisis sentimen.</p>
                    </div>
                    <button type="submit" class="btn btn-primary mt-6">⚡ Proses Sekarang</button>
                </form>
            </div>

            <div class="glass-panel p-6">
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
        </div>

        {{-- Kanan: Ringkasan Cepat --}}
        <div class="lg:w-2/3 flex-1">
            <div class="glass-panel p-6">
                <h2 class="text-lg font-semibold mb-6">📊 Ringkasan Terkini</h2>
                @if($analyses->isEmpty())
                    <div class="empty-state">
                        <span class="empty-icon">📈</span>
                        <h3>Belum Ada Data</h3>
                        <p class="text-sm">Upload file dataset menfess di sebelah kiri untuk memulai analisis. Setelah diproses, dashboard lengkap dengan grafik sentimen akan tampil di sini.</p>
                        <a href="#" class="btn btn-primary mt-4" onclick="event.preventDefault(); document.querySelector('input[type=file]').click();">
                            Coba Upload Sekarang
                        </a>
                    </div>
                @else
                    <p class="text-sm text-muted mb-6">Pilih salah satu riwayat analisis di sebelah kiri untuk melihat detail dashboard lengkap dengan grafik donet, tren sentimen, dan daftar teks paling positif/negatif.</p>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                        <div class="glass-panel p-4">
                            <div class="text-xs text-muted uppercase tracking-wider mb-1">Total Analisis</div>
                            <div class="text-xl font-bold text-main">{{ $analyses->count() }}</div>
                        </div>
                        @php
                            $latest = $analyses->first();
                            $latestSummary = $latest->result['summary'] ?? [];
                        @endphp
                        <div class="glass-panel p-4">
                            <div class="text-xs text-muted uppercase tracking-wider mb-1">Teks Terakhir Dianalisis</div>
                            <div class="text-xl font-bold text-main">{{ number_format($latestSummary['total_texts_analyzed'] ?? 0) }}</div>
                        </div>
                        <div class="glass-panel p-4">
                            <div class="text-xs text-muted uppercase tracking-wider mb-1">Waktu Proses Tercepat</div>
                            <div class="text-xl font-bold" style="color:var(--brand);">{{ $latest->execution_time_ms ?? 0 }} ms</div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection