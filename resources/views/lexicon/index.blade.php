@extends('layouts.app')

@section('title', 'Kamus Sentimen')

@section('content')
<div class="page-header">
    <div>
        <h1>Kamus Sentimen</h1>
        <p>Kelola kata yang digunakan Rust Engine untuk mengukur skor sentimen menfess.</p>
    </div>
</div>

<div class="panel panel-pad" style="margin-bottom: 1.5rem;">
    <div style="display: flex; gap: 0.5rem; margin-bottom: 1.5rem; flex-wrap: wrap;">
        <button class="btn btn-sm active" data-tab="positive">Kata Positif</button>
        <button class="btn btn-sm" data-tab="negative">Kata Negatif</button>
        <button class="btn btn-sm" data-tab="slang">Normalisasi Slang</button>
        <button class="btn btn-sm" data-tab="negation">Kata Negasi</button>
    </div>

    <div id="tab-positive" class="tab-content">
        <h3 style="font-size: 0.875rem; font-weight: 600; color: #34D399; margin-bottom: 0.75rem;">Kata Positif (skor +1 s.d. +3)</h3>
        @foreach($lexicon['positive'] as $level => $words)
            <div style="margin-bottom: 1rem;">
                <div class="mono" style="font-size: 0.75rem; color: var(--muted); margin-bottom: 0.4rem;">
                    {{ str_replace('_', ' ', $level) }}
                </div>
                <div style="display: flex; flex-wrap: wrap; gap: 0.4rem;">
                    @foreach($words as $word)
                        <span class="badge badge-pos" style="font-size: 0.75rem;">{{ $word }}</span>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    <div id="tab-negative" class="tab-content" style="display: none;">
        <h3 style="font-size: 0.875rem; font-weight: 600; color: #FB7185; margin-bottom: 0.75rem;">Kata Negatif (skor -1 s.d. -3)</h3>
        @foreach($lexicon['negative'] as $level => $words)
            <div style="margin-bottom: 1rem;">
                <div class="mono" style="font-size: 0.75rem; color: var(--muted); margin-bottom: 0.4rem;">
                    {{ str_replace('_', ' ', $level) }}
                </div>
                <div style="display: flex; flex-wrap: wrap; gap: 0.4rem;">
                    @foreach($words as $word)
                        <span class="badge badge-neg" style="font-size: 0.75rem;">{{ $word }}</span>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    <div id="tab-slang" class="tab-content" style="display: none;">
        <h3 style="font-size: 0.875rem; font-weight: 600; margin-bottom: 0.75rem;">Normalisasi Slang (gaul → baku)</h3>
        <table style="width: 100%; font-size: 0.875rem;">
            <thead>
                <tr>
                    <th style="width: 40%;">Slang</th>
                    <th>Kata Baku</th>
                </tr>
            </thead>
            <tbody>
                @foreach($lexicon['slang'] as $slang => $baku)
                    <tr>
                        <td class="mono" style="color: #FDBA74;">{{ $slang }}</td>
                        <td>{{ $baku }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div id="tab-negation" class="tab-content" style="display: none;">
        <h3 style="font-size: 0.875rem; font-weight: 600; color: #FBBF24; margin-bottom: 0.75rem;">Kata Negasi (membalik skor sentimen)</h3>
        <p class="muted" style="font-size: 0.875rem; margin-bottom: 1rem;">
            Jika kata negasi muncul di depan kata ber-sentimen, skornya dibalik.
            Contoh: <em>tidak bagus</em> → negatif • <em>jangan buruk</em> → positif.
        </p>
        <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
            @foreach($lexicon['negation'] as $word)
                <span class="badge badge-brand mono" style="font-size: 0.75rem; text-decoration: line-through; text-decoration-style: dashed;">{{ $word }}</span>
            @endforeach
        </div>
    </div>
</div>

<div class="panel panel-pad">
    <h3 style="font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem;">Cara Kerja Skor Sentimen</h3>
    <p class="muted" style="font-size: 0.875rem; line-height: 1.6;">
        Setiap kata dalam kalimat menfess dicocokkan dengan kamus di atas. Skor total adalah jumlah semua
        kata yang ditemukan. Skor <strong class="mono" style="color: #34D399;">> 0</strong> = Positif,
        <strong class="mono" style="color: #FB7185;">&lt; 0</strong> = Negatif,
        <strong class="mono" style="color: #CBD5E1;">= 0</strong> = Netral.
    </p>
</div>

@push('scripts')
<script>
document.querySelectorAll('[data-tab]').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('[data-tab]').forEach(b => b.classList.remove('btn-primary'));
        btn.classList.add('btn-primary');
        document.querySelectorAll('.tab-content').forEach(t => t.style.display = 'none');
        document.getElementById('tab-' + btn.dataset.tab).style.display = 'block';
    });
});
</script>
@endpush
@endsection
