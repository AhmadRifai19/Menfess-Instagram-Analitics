@extends('layouts.app')

@section('title', 'Riwayat Analisis')

@section('content')
<div class="page-header">
    <div>
        <h1>Riwayat Analisis</h1>
        <p>Daftar semua dataset yang pernah diproses oleh Rust Engine.</p>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="panel panel-pad">
    @if($analyses->isEmpty())
        <div class="empty">
            <div style="font-size: 2.5rem; margin-bottom: 0.5rem;">📊</div>
            <h3>Belum Ada Riwayat</h3>
            <p>Upload dataset pertama Anda untuk memulai.</p>
        </div>
    @else
        <table>
            <thead>
                <tr>
                    <th>Dataset</th>
                    <th class="mono">Post</th>
                    <th class="mono">Komentar</th>
                    <th>Sentimen</th>
                    <th class="mono">Waktu (ms)</th>
                    <th>Tanggal</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($analyses as $a)
                    @php
                        $res = $a->result ?? [];
                        $sent = $res['sentiment'] ?? [];
                        $totalSent = max(1, ($sent['positive'] ?? 0) + ($sent['neutral'] ?? 0) + ($sent['negative'] ?? 0));
                        $posPct = round((($sent['positive'] ?? 0) / $totalSent) * 100);
                        $neuPct = round((($sent['neutral'] ?? 0) / $totalSent) * 100);
                        $negPct = round((($sent['negative'] ?? 0) / $totalSent) * 100);
                    @endphp
                    <tr>
                        <td>
                            <div style="font-weight: 600;">{{ $a->dataset_name }}</div>
                            <div class="mono muted" style="font-size: 0.75rem; margin-top: 2px;">
                                {{ number_format($res['summary']['total_texts_analyzed'] ?? 0) }} teks dianalisis
                            </div>
                        </td>
                        <td class="mono">{{ number_format($a->total_posts) }}</td>
                        <td class="mono">{{ number_format($a->total_comments) }}</td>
                        <td style="min-width: 140px;">
                            <div style="display: flex; height: 8px; border-radius: 4px; overflow: hidden; margin-bottom: 4px; background: #1f1f23;">
                                <div style="width: {{ $posPct }}%; background: #34D399;"></div>
                                <div style="width: {{ $neuPct }}%; background: #94A3B8;"></div>
                                <div style="width: {{ $negPct }}%; background: #FB7185;"></div>
                            </div>
                            <div style="display: flex; gap: 8px; font-size: 0.7rem;">
                                <span class="mono" style="color: #34D399;">{{ $posPct }}% pos</span>
                                <span class="mono" style="color: #94A3B8;">{{ $neuPct }}% net</span>
                                <span class="mono" style="color: #FB7185;">{{ $negPct }}% neg</span>
                            </div>
                        </td>
                        <td class="mono" style="color: #FDBA74;">{{ $a->execution_time_ms }}</td>
                        <td class="muted" style="white-space: nowrap;">{{ $a->created_at->diffForHumans() }}</td>
                        <td>
                            <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                                <a href="{{ route('dashboard.show', $a) }}" class="btn btn-sm">Buka di Inspector</a>
                                <form action="{{ route('history.destroy', $a) }}" method="POST" onsubmit="return confirm('Hapus analisis ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm" style="color:#FB7185; border-color:rgba(244,63,94,0.3);">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div style="margin-top: 1rem;">
            {{ $analyses->links() }}
        </div>
    @endif
</div>
@endsection
