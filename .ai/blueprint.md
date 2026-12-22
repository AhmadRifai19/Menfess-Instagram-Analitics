# Project Brief: Menfess Instagram Analytics (Laravel + Rust)

## 1. Gambaran Umum Proyek
Membangun aplikasi web pengolah dan analitik data dari akun **Menfess Instagram** publik (misalnya menfess kampus, kota, atau komunitas). Sistem ini menggabungkan **Laravel** sebagai orkestrator web/UI dan **Rust** sebagai *high-performance data crunching engine* untuk memproses dataset JSON/CSV dalam jumlah besar secara cepat dan paralel.

## 2. Tech Stack & Arsitektur
Gunakan arsitektur **Microservice REST API Lokal** (lebih stabil dan mudah di-maintain dibanding FFI langsung):

- **Frontend & Orchestrator (Laravel 13)**
  - Autentikasi pengguna, manajemen *project/dataset*, dan upload file JSON/CSV hasil scraping.
  - Komunikasi HTTP ke Rust service menggunakan `Illuminate\Support\Facades\Http`.
  - Penyimpanan hasil agregasi/ringkasan ke database (SQLite/MySQL).
  - Visualisasi data menggunakan Blade + Chart.js / ApexCharts.
- **Data Processing Engine (Rust + Axum)**
  - Framework web: `axum` + `tokio` (async runtime).
  - Parsing & Serialisasi: `serde`, `serde_json`, `csv`.
  - Parallel Processing: `rayon` untuk iterasi multi-threading pada ribuan teks caption & komentar.
  - Regex & Text Cleaning: `regex` (untuk pembersihan teks, normalisasi bahasa gaul/singkatan, dan deteksi spam).
- **Sumber Data (Input)**
  - File JSON/CSV hasil export dari **Apify Free Tier** atau **Instaloader**.
  - **Catatan Keamanan:** Hanya memproses data dari akun **Publik**.

## 3. Fitur Utama yang Harus Dibangun

### A. Sisi Laravel (Web & Dashboard)
1. **Upload & Ingestion:** Form upload file `.json` atau `.csv` hasil scraping menfess.
2. **Job Dispatcher:** Mengirim path file atau payload JSON ke endpoint Rust service.
3. **Dashboard Analitik:**
   - Ringkasan metrik (Total Post, Total Komentar, Total Likes, Rata-rata Engagement Rate).
   - Grafik **Top Keywords / Trending Topics** (*word frequency*).
   - Grafik **Peak Hours** (distribusi jam dan hari postingan paling ramai).
   - Rasio **Komentar Bersih vs. Komentar Spam/Bot**.
   - Daftar *Top 10 Posts* berdasarkan *engagement*.
   - **Benchmark Panel:** Perbandingan waktu eksekusi (`execution_time_ms`) pemrosesan Rust vs. PHP murni.

### B. Sisi Rust (Analytics Engine)
1. **Endpoint `POST /api/analyze`:**
   - Menerima payload JSON atau *local file path* dataset menfess.
   - Melakukan *cleaning* teks secara paralel (`rayon`): *case folding*, hapus URL/mention/hashtag/tanda baca, dan *stopword removal* bahasa Indonesia + bahasa gaul menfess (`yg`, `gk`, `ga`, `mfs`, `min`, `nya`, `di`, `ke`, dll.).
2. **Analisis Frekuensi Kata:** Menghitung Top-N kata kunci yang paling sering muncul di *caption* dan *komentar*.
3. **Analisis Waktu (Peak Hours):** Mengelompokkan *timestamp* postingan berdasarkan jam (00–23) dan hari (Senin–Minggu) dalam zona waktu WIB (UTC+7).
4. **Deteksi Spam / Bot:** Menggunakan pola `regex` untuk mendeteksi dan menghitung komentar spam (promosi judi online, pinjol, penipuan, dll.).
5. **Analisis Sentimen Dasar (Rule-Based / Lexicon):** Mengklasifikasikan sentimen komentar/caption ke `positif`, `netral`, atau `negatif`.

## 4. Kontrak API (Laravel -> Rust)

### Request (`POST http://127.0.0.1:8080/api/analyze`)
```json
{
  "file_path": "/absolute/path/to/storage/app/datasets/menfess_sample.json",
  "top_keywords_limit": 20
}
```

### Response (`200 OK`)
```json
{
  "status": "success",
  "execution_time_ms": 14,
  "summary": {
    "total_posts": 300,
    "total_comments": 4520,
    "total_likes": 58900,
    "avg_engagement_rate": 4.2,
    "spam_comments_count": 312
  },
  "top_keywords": [
    { "word": "kuliah", "count": 145 },
    { "word": "skripsi", "count": 98 }
  ],
  "peak_hours": [
    { "hour": 19, "post_count": 42, "avg_comments": 24.5 }
  ],
  "sentiment": {
    "positive": 1200,
    "neutral": 2100,
    "negative": 1220
  }
}
```
