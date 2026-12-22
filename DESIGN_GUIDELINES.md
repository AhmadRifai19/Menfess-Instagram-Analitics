# Design Guidelines: Menfess Sentiment Inspector (Social Feed Layout)

## 1. Konsep & Filosofi Visual
- **Tema:** Social Feed Inspector — bukan dashboard admin kaku, melainkan antarmuka pembaca percakapan media sosial (*master-detail layout*) yang responsif dan modern.
- **Gaya Visual:** Clean Dark Mode (`#09090B`) dengan *border* tipis tegas (`#27272A`) dan nuansa permukaan kartu ringan (`#111114`).
- **Transparansi Algoritma (Nilai Jual):** Tampilkan alasan di balik skor sentimen langsung di dalam kalimat menggunakan **Word Highlighting** (sorotan warna pada kata pemicu positif/negatif/negasi).

## 2. Palet Warna & Highlighting
- **Canvas Background:** `#09090B`
- **Card Surface:** `#111114` (hover: `#18181B`)
- **Border:** `#27272A`
- **Aksen Rust Engine:** `#F97316` (Orange 500)
- **Warna Sentimen (Badge, Filter, & Word Highlight):**
  - **Positif:** Teks `#34D399` | Background Highlight `rgba(16, 185, 129, 0.16)` | Border `rgba(16, 185, 129, 0.35)`
  - **Netral:** Teks `#CBD5E1` | Background Badge `rgba(148, 163, 184, 0.12)`
  - **Negatif:** Teks `#FB7185` | Background Highlight `rgba(244, 63, 94, 0.16)` | Border `rgba(244, 63, 94, 0.35)`
  - **Negasi (Pembalik Skor):** Teks `#FBBF24` | Garis bawah putus-putus (*dashed underline*) `rgba(251, 191, 36, 0.6)`

## 3. Tipografi
- **UI & Teks Menfess:** `Plus Jakarta Sans` atau `Inter` (ukuran isi `14px–15px`, `leading-relaxed` agar nyaman dibaca seperti *feed* sosial media).
- **Metrik & Telemetry:** `JetBrains Mono` dengan `tabular-nums` (untuk skor `+3`, `-2`, jumlah data, dan `execution_time_ms`).

## 4. Arsitektur Layout (Master-Detail Split View)
Gunakan layout 2 kolom utama di layar desktop agar pengguna bisa memfilter dan membaca tanpa pindah halaman:

### Top Bar (Ringkas & Sticky)
- Judul: `Menfess Inspector`
- **Rust Telemetry Pill:** Menampilkan badge monospace ringkas (contoh: `⚡ 1,500 posts • 12 ms`).
- Tombol: `Upload JSON`

### Kolom Kiri (40% / Sticky Panel — Overview & Kontrol)
Panel ini tetap diam (*sticky*) saat pengguna menggulir daftar menfess di sebelah kanan:
1. **Sentiment Pulse Bar:** Satu *stacked bar* horizontal penuh yang menunjukkan proporsi Positif (hijau) – Netral (abu) – Negatif (merah).
2. **Donut Chart Interaktif (Chart.js):**
   - Klik segmen **Positif / Netral / Negatif** langsung memfilter daftar *feed* di kolom kanan.
   - Tampilkan angka total di tengah grafik.
3. **Quick Filter Chips:** Tombol pil cepat: `Semua`, `Positif`, `Netral`, `Negatif` + dropdown urutan (`Skor Tertinggi`, `Skor Terendah`, `Terbaru`).
4. **Search Box:** Cari kata kunci tertentu di dalam dataset secara instan (*client-side* dengan Alpine.js/JS).

### Kolom Kanan (60% — Social Feed Stream)
Berisi daftar kartu kutipan menfess yang bergulir vertikal:
- **Struktur 1 Kartu Menfess:**
  - **Header Kartu:** Timestamp (misal: `2 jam lalu` / tanggal) + **Sentiment Badge** (contoh: `● Negatif` beserta skor monospace `-3`).
  - **Body Teks (dengan Word Highlighting):**
    - Kata positif otomatis dibungkus `<mark>` hijau halus.
    - Kata negatif otomatis dibungkus `<mark>` merah halus.
    - Kata negasi (`tidak`, `bukan`, `gk`) diberi *dashed underline* kuning agar pengguna langsung paham jika terjadi pembalikan skor.
  - **Footer Kartu (Opsional):** Ringkasan kata yang memicu skor (contoh: `Triggered: "tidak" + "nyaman" (-1), "parah" (-1)`).

## 5. Interaksi & State Penting
- **Cross-Filtering Mulus:** Mengklik segmen grafik di kiri atau *filter chip* langsung memperbarui *feed* di kanan tanpa *reload* halaman (gunakan Alpine.js atau Vue/React ringan).
- **Hover Card:** Kartu menfess sedikit terangkat/berubah border menjadi lebih terang saat diarahkan kursor.
- **Empty State (Filter Kosong):** Jika pencarian/filter tidak menemukan hasil, tampilkan pesan singkat dan tombol `Reset Filter`.
