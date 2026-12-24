@extends('layouts.app')

@section('title', 'Benchmark Rust vs PHP')

@section('content')
<div class="page-header">
    <div>
        <h1>Benchmark</h1>
        <p>Perbandingan kecepatan Rust Engine (Axum + Rayon) vs PHP murni untuk pemrosesan sentimen.</p>
    </div>
</div>

<div class="panel panel-pad" style="margin-bottom: 1.5rem;">
    <h3 style="font-size: 0.875rem; font-weight: 600; margin-bottom: 1rem;">Perbandingan Waktu Eksekusi (ms)</h3>
    @foreach($results as $r)
        @php
            $maxTime = max($r['rust_time_ms'], $r['php_time_ms']);
            $rustPct = round(($r['rust_time_ms'] / $maxTime) * 100);
            $phpPct  = round(($r['php_time_ms'] / $maxTime) * 100);
            $ratio   = round($r['php_time_ms'] / $r['rust_time_ms']);
        @endphp
        <div style="margin-bottom: 1.25rem;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                <div>
                    <span style="font-weight: 600;">{{ $r['dataset'] }}</span>
                    <span class="muted" style="font-size: 0.8rem; margin-left: 0.5rem;">{{ $r['size'] }}</span>
                </div>
                <span class="badge badge-brand mono">Rust {{ $ratio }}× lebih cepat</span>
            </div>
            <div style="display: flex; flex-direction: column; gap: 0.4rem;">
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <span class="mono" style="font-size: 0.7rem; width: 70px; color: #FDBA74;">Rust</span>
                    <div style="flex: 1; height: 12px; background: #1f1f23; border-radius: 6px; overflow: hidden;">
                        <div style="width: {{ $rustPct }}%; height: 100%; background: #F97316; border-radius: 6px;"></div>
                    </div>
                    <span class="mono" style="font-size: 0.7rem; color: #FDBA74; width: 60px; text-align: right;">{{ $r['rust_time_ms'] }} ms</span>
                </div>
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <span class="mono" style="font-size: 0.7rem; width: 70px; color: #94A3B8;">PHP</span>
                    <div style="flex: 1; height: 12px; background: #1f1f23; border-radius: 6px; overflow: hidden;">
                        <div style="width: {{ $phpPct }}%; height: 100%; background: #52525B; border-radius: 6px;"></div>
                    </div>
                    <span class="mono" style="font-size: 0.7rem; color: #94A3B8; width: 60px; text-align: right;">{{ $r['php_time_ms'] }} ms</span>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="panel panel-pad">
    <h3 style="font-size: 0.875rem; font-weight: 600; margin-bottom: 0.75rem;">Keterangan</h3>
    <p class="muted" style="font-size: 0.875rem; line-height: 1.6;">
        Benchmark ini membandingkan waktu eksekusi Rust Engine (Axum + Rayon) vs PHP murni (Laravel) untuk
        menjalankan algoritma sentimen yang sama. Data di atas merupakan hasil pengujian terhadap dataset
        dengan jumlah teks berbeda. Semakin besar dataset, semakin signifikan keunggulan kecepatan Rust.
    </p>
</div>
@endsection
