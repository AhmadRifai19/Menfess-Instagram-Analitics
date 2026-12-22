# Project Brief: Laravel + Rust Menfess Sentiment Analytics

## 1. Tujuan
Membangun website pengolah data untuk menganalisis **sentimen** (Positif, Netral, Negatif) dari dataset JSON hasil scraping akun menfess Instagram.

## 2. Arsitektur
- **Laravel (Web & Orchestrator):** Upload file JSON, validasi, simpan riwayat hasil ke database, dan tampilkan dashboard grafik (Chart.js/ApexCharts).
- **Rust + Axum (Sentiment Engine):** Menerima array JSON postingan/komentar, melakukan *text cleaning*, normalisasi bahasa gaul, skoring berbasis kamus (*lexicon-based*) dengan penanganan negasi secara paralel (`rayon`), lalu mengembalikan ringkasan JSON + `execution_time_ms`.

## 3. Scope Analisis (Fokus Utama)
- Klasifikasi sentimen: Positif (skor > 0), Netral (skor == 0), Negatif (skor < 0).
- Normalisasi slang Indonesia (`gk`/`ga`/`nggak` -> `tidak`, `bgt` -> `banget`, `bgs` -> `bagus`).
- Penanganan negasi (`tidak bagus` -> skor dibalik menjadi negatif).
- Output: Total teks, distribusi sentimen, waktu eksekusi (ms), dan daftar teks paling positif/negatif.
