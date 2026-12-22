# Design Guidelines: Menfess Sentiment Analytics (Laravel + Rust)

## 1. Konsep & Tema Visual
- **Gaya Utama:** Clean Dark Mode dengan sentuhan *glassmorphism* halus (latar gelap yang nyaman di mata, kartu semi-transparan dengan *border* tipis).
- **Prioritas Layout:** *Uncluttered* — fokus pada keterbacaan angka statistik, grafik sentimen, dan potongan teks menfess.
- **Sudut & Spasi:** Gunakan *border-radius* konsisten (`rounded-2xl` untuk kartu utama, `rounded-xl` untuk tombol/input) dan jarak antar elemen yang lega (`gap-6`, `p-6`).

## 2. Palet Warna (Semantic Colors)
Gunakan warna secara fungsional agar pengguna langsung memahami hasil sentimen secara instan:

- **Background Utama:** `#0B0F19` (Slate sangat gelap)
- **Surface / Kartu:** `rgba(17, 24, 39, 0.7)` dengan `backdrop-blur-md` dan border `rgba(255, 255, 255, 0.08)`
- **Aksen Utama (Brand / Rust Engine):** `#F97316` (Orange 500) atau `#6366F1` (Indigo 500)
- **Warna Sentimen (Wajib konsisten di grafik & badge):**
  - **Positif:** `#10B981` (Emerald 500) | teks/badge: `#34D399`
  - **Netral:** `#94A3B8` (Slate 400) | teks/badge: `#CBD5E1`
  - **Negatif:** `#F43F5E` (Rose 500) | teks/badge: `#FB7185`
- **Teks:**
  - Judul / Angka utama: `#F8FAFC`
  - Label / Deskripsi sekunder: `#94A3B8`

## 3. Tipografi
- **Font Utama (UI & Teks Menfess):** `Inter` atau `Plus Jakarta Sans`
- **Font Angka & Metrik (KPI / Waktu ms / Skor):** `JetBrains Mono` atau gunakan class `tabular-nums` agar angka sejajar rapi.
- **Hierarki Ukuran:**
  - Judul halaman: `24px–28px`, `font-semibold`
  - Angka KPI besar: `28px–32px`, `font-bold`
  - Teks isi menfess: `14px`, `leading-relaxed`
  - Badge / Label kecil: `12px`, `font-medium`

## 4. Struktur Layout Dashboard
Gunakan sistem grid responsif (*desktop-first*, tetap rapi di layar mobile):

1. **Header Ringkas**
   - Judul proyek: `Menfess Sentiment Engine`
   - Indikator status server Rust: `● Engine Ready`
   - Tombol utama: **Upload JSON Baru**

2. **Baris 1 — KPI Cards (Grid 4 Kolom)**
   - Total Teks Dianalisis
   - Sentimen Dominan (dengan badge warna sesuai hasil)
   - Total Komentar Negatif
   - **Rust Execution Time** (misal: `12 ms`, diberi aksen warna oranye `#F97316`)

3. **Baris 2 — Visualisasi Utama (Grid 12 Kolom)**
   - **Kiri (4 kolom):** *Donut Chart* (Distribusi Positif / Netral / Negatif) dengan total angka di tengah lubang donat.
   - **Kanan (8 kolom):** *Line / Area Chart* (Tren Sentimen berdasarkan `timestamp`).

4. **Baris 3 — Daftar Sorotan (Grid 2 Kolom Sejajar)**
   - **Kolom Kiri:** *Top 5 Paling Positif* (kartu dengan aksen garis vertikal hijau di sisi kiri + badge skor seperti `+4`).
   - **Kolom Kanan:** *Top 5 Paling Negatif* (kartu dengan aksen garis vertikal merah di sisi kiri + badge skor seperti `-3`).

## 5. Interaksi & UX State
- **Upload Zone:** Area *drag-and-drop* dengan *dashed border* yang berubah warna saat file di-*hover*.
- **Loading State:** Saat Laravel mengirim file ke Rust, tampilkan *skeleton loader* atau *spinner* bertuliskan `"Analyzing sentiment with Rust engine..."`.
- **Hover Effect:** Beri transisi halus pada kartu (`transition-colors duration-200`) tanpa animasi berlebihan.
- **Empty State:** Jika belum ada dataset yang diunggah, tampilkan pesan singkat di tengah halaman beserta tombol untuk mencoba file sampel JSON.
