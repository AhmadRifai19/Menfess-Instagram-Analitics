@extends('layouts.app')
@section('title', 'Dashboard Menfess Analytics')

@section('content')
<div class="page-header">
    <div>
        <h1>Menfess Analytics Dashboard</h1>
        <p>Upload dataset JSON/CSV dari Apify, proses dengan Rust Engine, dan lihat hasil analitik secara instan.</p>
    </div>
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
    {{-- ═══ LEFT PANEL: Upload + Recent Analyses ═══ --}}
    <div class="panel" style="width:340px; min-width:340px; flex-shrink:0;">
        <h2>📤 Upload Dataset</h2>
        <p class="text-muted">Format: <code>.json</code> atau <code>.csv</code> hasil scraping Apify.</p>

        <form action="{{ route('dashboard.process') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-row">
                <label class="form-label">File Dataset</label>
                <input type="file" name="dataset" class="form-input file-input" accept=".json,.csv" required>
                <span class="form-text">Maksimal 5 MB.</span>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;">⚡ Proses Sekarang</button>
        </form>

        <hr>
        <h2>📁 Riwayat Analisis</h2>
        @if($analyses->isEmpty())
            <p class="text-muted">Belum ada analisis. Upload dataset pertama Anda!</p>
        @else
            @foreach($analyses as $a)
                <div class="analysis-item">
                    <div>
                        <strong>{{ $a->dataset_name }}</strong>
                        <div class="analysis-meta">
                            {{ $a->total_posts }} post · {{ $a->total_comments }} komentar · {{ $a->created_at->diffForHumans() }}
                        </div>
                    </div>
                    <div class="analysis-actions">
                        <a href="{{ route('dashboard.show', $a) }}" class="btn btn-sm">Lihat</a>
                        <form action="{{ route('dashboard.destroy', $a) }}" method="POST" onsubmit="return confirm('Hapus analisis ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">✕</button>
                        </form>
                    </div>
                </div>
            @endforeach
        @endif
    </div>

    {{-- ═══ RIGHT PANEL: Quick Stats Placeholder ═══ --}}
    <div class="panel flex-1">
        <h2>📊 Ringkasan</h2>
        @if($analyses->isEmpty())
            <div class="empty-state">
                <div class="empty-icon">📊</div>
                <h3>Belum Ada Data</h3>
                <p>Upload file dataset menfess di panel sebelah kiri untuk memulai analisis. Setelah diproses, dashboard lengkap akan tampil di sini.</p>
            </div>
        @else
            <p class="text-muted">Pilih salah satu riwayat analisis di panel kiri untuk melihat dashboard lengkap dengan grafik keyword, peak hours, dan sentimen.</p>
        @endif
    </div>
</div>

<style>
.dashboard-grid { display: flex; gap: 1.25rem; align-items: flex-start; flex-wrap: wrap; }
.panel { background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; padding: 1.25rem 1.5rem; }
.panel h2 { font-size: 1.05rem; font-weight: 700; margin: 0 0 0.5rem; }
.file-input { font-size: 0.85rem; padding: 0.5rem; }
.analysis-item { display: flex; justify-content: space-between; align-items: center; padding: 0.6rem 0; border-bottom: 1px solid #f1f5f9; gap: 0.5rem; }
.analysis-item:last-child { border-bottom: none; }
.analysis-item strong { font-size: 0.9rem; color: #1e293b; }
.analysis-meta { font-size: 0.75rem; color: #94a3b8; margin-top: 0.1rem; }
.analysis-actions { display: flex; gap: 0.35rem; }
.alert-error { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
.empty-state { text-align: center; padding: 2.5rem 1rem; }
.empty-icon { font-size: 3rem; margin-bottom: 0.5rem; }
.empty-state h3 { font-size: 1.1rem; margin: 0 0 0.5rem; }
.empty-state p { color: #64748b; font-size: 0.9rem; max-width: 300px; margin: 0 auto; }
.flex-1 { flex: 1; min-width: 300px; }
hr { margin: 1rem 0; border: none; border-top: 1px solid #e2e8f0; }
</style>
@endsection
