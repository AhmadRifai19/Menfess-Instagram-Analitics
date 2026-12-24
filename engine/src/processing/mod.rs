use std::collections::HashMap;
use std::fs;
use std::time::Instant;

use chrono::{DateTime, Utc};
use rayon::prelude::*;
use regex::Regex;
use serde_json::{Value};

use crate::models::{
    AnalyzeRequest, AnalyzeResponse, KeywordCount, Sentiment, SentimentTrend, Summary,
    TextItem, TextSentiment,
};

/// Stopwords untuk konteks bahasa Indonesia + slang menfess
const STOPWORDS: &[&str] = &[
    "yg", "yang", "gk", "gak", "ga", "mfs", "min", "nya", "pun", "itu", "ini",
    "dengan", "dan", "atau", "tapi", "tidak", "saya", "kamu", "ia", "dia",
    "di", "ke", "ya", "oh", "hmm", "kok", "pun", "ini", "itu", "pun",
    "dan", "pun", "saja", "sangat", "sudah", "belum", "akan", "ada", "banyak",
    "saya", "kamu", "dia", "mereka", "kalian", "mereka",
];

/// Pola regex untuk mendeteksi komentar spam (judol, pinjol, dll)
const SPAM_PATTERN: &str = r"(?i)(judol|slot\s?(gacor|gudang|rtp|jackpot)|gacor|pinjol|pinjam\s+cepat|top\s?up\s?murah|situs\s?slot|link\s?(slot|judi)|daftar\s?(slot|akun\s?judi)|gampang\s?menang|prediksi\s?angka|omg\b)";

/// Lexicon sentimen Bahasa Indonesia (kata = skor)
/// Skor positif = +1 hingga +3, Skor negatif = -1 hingga -3
const SENTIMENT_LEXICON: &[(&str, i32)] = &[
    // Positif (3)
    ("mantap", 3), ("keren", 3), ("hebat", 3), ("luar biasa", 3), ("sangat bagus", 3),
    ("terbaik", 3), ("luwes", 3), ("sehat", 3), ("sukses", 3),
    // Positif (2)
    ("bagus", 2), ("baik", 2), ("indah", 2), ("cantik", 2), ("rapi", 2),
    ("asik", 2), ("seru", 2), ("menyenangkan", 2), ("senang", 2), ("bahagia", 2),
    ("banget", 2), ("great", 2), ("nice", 2), ("love", 2), ("wow", 2),
    ("hehe", 2), ("haha", 2), ("ok", 2), ("oke", 2),
    // Positif (1)
    ("suka", 1), ("nyaman", 1), ("nyaman", 1), ("cukup", 1), ("bisa", 1),
    ("baguslah", 1), ("okeh", 1),
    // Netral / nol (tidak masuk skoring tapi dibagi untuk referensi)
    ("biasa", 0), ("normal", 0), ("standar", 0),
    // Negatif (-1)
    ("buruk", -1), ("jelek", -1), ("kecewa", -1), ("parah", -1), ("susah", -1),
    ("mengganggu", -1), ("berisik", -1), ("menjengkelkan", -1), ("jengkel", -1),
    ("marah", -1), ("kesal", -1), ("benci", -1), ("sad", -1), ("duka", -1),
    // Negatif (-2)
    ("buruk sekali", -2), ("jelek banget", -2), ("parah banget", -2),
    ("sangat buruk", -2), ("sangat jelek", -2), ("terlalu", -2), ("ngeri", -2),
    ("menakutkan", -2), ("cemas", -2),
    // Negatif (-3)
    ("terburuk", -3), ("terjelek", -3), ("ampas", -3), ("sampah", -3),
    ("banget jelek", -3), ("sampah banget", -3),
];

/// Slang normalisasi peta (kode slang -> kata baku)
const SLANG_MAP: &[(&str, &str)] = &[
    ("gk", "tidak"),
    ("ga", "tidak"),
    ("nggak", "tidak"),
    ("ngga", "tidak"),
    ("gak", "tidak"),
    ("bgt", "banget"),
    ("bgs", "bagus"),
    ("kyk", "kayak"),
    ("sm", "sama"),
    ("dg", "dengan"),
    ("knp", "kenapa"),
    ("tdk", "tidak"),
    ("tp", "tapi"),
    ("dlm", "dalam"),
    ("blm", "belum"),
    ("sdh", "sudah"),
    ("krn", "karena"),
    ("yg", "yang"),
    ("mksd", "maksud"),
    ("jg", "juga"),
    ("blh", "boleh"),
    ("bgt", "banget"),
    ("ga", "tidak"),
    ("bgt", "banget"),
];

/// Normalisasi teks: lowercase, hapus URL/mention/hashtag/tanda baca,
/// pecah jadi token, filter stopwords.
fn normalize_text(text: &str) -> Vec<String> {
    let lower = text.to_lowercase();
    let re = Regex::new(r"https?://\S+|www\.\S+|@\w+|#\w+").unwrap();
    let cleaned = re.replace_all(&lower, " ");
    cleaned
        .split(|c: char| !c.is_alphanumeric())
        .filter(|w| w.len() > 1 && !STOPWORDS.contains(w))
        .map(|s| s.to_string())
        .collect()
}

/// Terapkan normalisasi slang pada teks asli
fn normalize_slang(text: &str) -> String {
    let mut result = text.to_lowercase();
    for (slang, resmi) in SLANG_MAP {
        result = result.replace(slang, resmi);
    }
    result
}

/// Deteksi pola negasi (tidak, jangan, kurang, bukan, tidak pernah, dll.)
const NEGATION_WORDS: &[&str] = &["tidak", "jangan", "kurang", "bukan", "belum", "never", "no"];

/// Hitung skor sentimen untuk satu teks (lexicon-based + penanganan negasi)
fn score_sentiment(text: &str) -> i32 {
    let normalized = normalize_slang(text);
    let words: Vec<&str> = normalized.split_whitespace().collect();
    let mut score = 0i32;
    let mut i = 0;

    while i < words.len() {
        let w = words[i];

        // Cek penanganan negasi (misal: "tidak bagus")
        if NEGATION_WORDS.contains(&w) {
            let multiplier: i32 = -1;
            if i + 1 < words.len() {
                i += 1;
                let next_w = words[i];
                if let Some(&(_, s)) = SENTIMENT_LEXICON.iter().find(|(kw, _)| *kw == next_w) {
                    score += s * multiplier;
                }
            }
            i += 1;
            continue;
        }

        if let Some(&(_, s)) = SENTIMENT_LEXICON.iter().find(|(kw, _)| *kw == w) {
            score += s;
        }
        i += 1;
    }

    score
}

/// Klasifikasi sentimen dari skor
fn classify_sentiment(score: i32) -> &'static str {
    if score > 0 {
        "positive"
    } else if score < 0 {
        "negative"
    } else {
        "neutral"
    }
}

fn is_spam(text: &str) -> bool {
    static RE: std::sync::OnceLock<Regex> = std::sync::OnceLock::new();
    let re = RE.get_or_init(|| Regex::new(SPAM_PATTERN).unwrap());
    re.is_match(text)
}

/// Parse timestamp dari Apify: format ISO "2026-12-22T01:37:52.000Z"
fn parse_timestamp(s: &str) -> Option<DateTime<Utc>> {
    // Coba RFC3339 dulu, fallback ke format unix seconds
    if let Ok(dt) = chrono::DateTime::parse_from_rfc3339(s) {
        return Some(dt.with_timezone(&Utc));
    }
    // Coba unix timestamp (string)
    if let Ok(secs) = s.parse::<i64>() {
        return DateTime::from_timestamp(secs, 0);
    }
    None
}

struct ParsedRecord {
    text: String,
    timestamp: Option<String>,  // String format ISO untuk frontend
    likes: u64,
    is_comment: bool,
}

fn detect_topic(words: &[&str]) -> &'static str {
    let fasilitas = [
        "kantin", "parkiran", "wifi", "ac", "toilet", "lab", "pelayanan",
        "gedung", "perpus", "mushola", "panas", "kotor", "rusak", "antri",
    ];
    let akademik = [
        "tugas", "dosen", "ujian", "uts", "uas", "ukt", "krs", "jadwal",
        "kuliah", "nilai", "skripsi", "seminar", "event", "panitia", "ukm",
    ];
    let curhat = [
        "pacar", "gebetan", "temen", "sahabat", "putus", "rindu", "kangen",
        "capek", "sedih", "baper", "php", "ghosting", "toxic", "crush", "pdkt",
    ];
    let info = [
        "info", "tanya", "loker", "dijual", "jual", "beli", "hilang",
        "ketemu", "rekomendasi", "rekom", "kos", "kontrakan", "harga", "alamat",
    ];

    let mut counts = [
        ("fasilitas", words.iter().filter(|w| fasilitas.contains(w)).count()),
        ("akademik", words.iter().filter(|w| akademik.contains(w)).count()),
        ("curhat", words.iter().filter(|w| curhat.contains(w)).count()),
        ("info", words.iter().filter(|w| info.contains(w)).count()),
    ];

    counts.sort_by(|a, b| b.1.cmp(&a.1));

    if counts[0].1 > 0 {
        counts[0].0
    } else {
        "umum"
    }
}

/// Parse dataset JSON dari format Apify
fn parse_dataset(file_path: &str) -> Result<Vec<ParsedRecord>, String> {
    let data = fs::read_to_string(file_path)
        .map_err(|e| format!("Gagal baca file '{file_path}': {e}"))?;
    let json: Value =
        serde_json::from_str(&data).map_err(|e| format!("JSON tidak valid: {e}"))?;

    let mut results = Vec::new();

    // Format Apify: array of post objects, tiap post punya "latestComments"
    if let Value::Array(posts) = &json {
        for post in posts {
            if let Some(obj) = post.as_object() {
                // Ambil caption posting utama
                let caption = obj
                    .get("caption")
                    .and_then(|v| v.as_str())
                    .unwrap_or("")
                    .to_string();
                let likes = obj
                    .get("likesCount")
                    .and_then(|v| v.as_u64())
                    .unwrap_or(0);
                let ts_str = obj
                    .get("timestamp")
                    .and_then(|v| v.as_str());
                let timestamp = ts_str.and_then(parse_timestamp);
                let timestamp_str = timestamp.map(|dt| dt.format("%Y-%m-%dT%H:%M:%S%.3fZ").to_string());

                if !caption.is_empty() {
                    results.push(ParsedRecord {
                        text: caption,
                        timestamp: timestamp_str,
                        likes,
                        is_comment: false,
                    });
                }

                // Ambil komentar-komentar
                if let Some(comments) = obj
                    .get("latestComments")
                    .and_then(|v| v.as_array())
                {
                    for c in comments {
                        if let Some(c_obj) = c.as_object() {
                            let text = c_obj
                                .get("text")
                                .and_then(|v| v.as_str())
                                .unwrap_or("")
                                .to_string();
                            let c_ts = c_obj
                                .get("timestamp")
                                .and_then(|v| v.as_str())
                                .and_then(parse_timestamp);
                            let c_timestamp_str = c_ts.map(|dt| dt.format("%Y-%m-%dT%H:%M:%S%.3fZ").to_string());

                            if !text.is_empty() {
                                results.push(ParsedRecord {
                                    text,
                                    timestamp: c_timestamp_str,
                                    likes: c_obj
                                        .get("likesCount")
                                        .and_then(|v| v.as_u64())
                                        .unwrap_or(0),
                                    is_comment: true,
                                });
                            }
                        }
                    }
                }
            }
        }
    }

    if results.is_empty() {
        return Err("Dataset kosong atau format tidak dikenali".to_string());
    }

    Ok(results)
}

pub async fn analyze_dataset(req: &AnalyzeRequest) -> Result<AnalyzeResponse, String> {
    let start = Instant::now();

    let items = parse_dataset(&req.file_path)?;

    // Hitung jumlah total
    let total_posts = items.iter().filter(|r| !r.is_comment).count() as u64;
    let total_comments = items.iter().filter(|r| r.is_comment).count() as u64;
    let total_likes: u64 = items.iter().map(|r| r.likes).sum();
    let total_texts = items.len() as u64;

    // Paralel: keyword counting (posts saja) & deteksi spam + sentiment per teks
    let (top_keywords, spam_sentiment_data) = rayon::join(
        || {
            // Keyword frequency dari caption (posts)
            let mut map: HashMap<String, u64> = HashMap::new();
            for rec in items.iter() {
                if !rec.is_comment {
                    for word in normalize_text(&rec.text) {
                        *map.entry(word).or_insert(0) += 1;
                    }
                }
            }
            let mut sorted: Vec<_> = map.into_iter().collect();
            sorted.sort_by(|a, b| b.1.cmp(&a.1));
            sorted
                .into_iter()
                .take(req.top_keywords_limit)
                .map(|(word, count)| KeywordCount { word, count })
                .collect()
        },
        || {
            let spam_count = items
                .par_iter()
                .filter(|r| is_spam(&r.text))
                .count() as u64;

            // Sentiment scoring per teks (lexicon-based + negasi)
            let mut scored_texts: Vec<(i32, String)> = items
                .par_iter()
                .map(|r| (score_sentiment(&r.text), r.text.clone()))
                .collect();

            let (mut pos, mut neu, mut neg) = (0u64, 0u64, 0u64);
            for &(score, _) in &scored_texts {
                match classify_sentiment(score) {
                    "positive" => pos += 1,
                    "negative" => neg += 1,
                    _ => neu += 1,
                }
            }

            let sentiment = Sentiment {
                positive: pos,
                neutral: neu,
                negative: neg,
            };

            // Top 5 positif & negatif berdasarkan skor
            scored_texts.sort_by(|a, b| b.0.cmp(&a.0));
            let top_positive_texts: Vec<TextSentiment> = scored_texts
                .iter()
                .filter(|(s, _)| *s > 0)
                .take(5)
                .map(|(score, text)| TextSentiment {
                    text: text.clone(),
                    score: *score,
                })
                .collect();

            scored_texts.sort_by(|a, b| a.0.cmp(&b.0));
            let top_negative_texts: Vec<TextSentiment> = scored_texts
                .iter()
                .filter(|(s, _)| *s < 0)
                .take(5)
                .map(|(score, text)| TextSentiment {
                    text: text.clone(),
                    score: *score,
                })
                .collect();

            (spam_count, sentiment, top_positive_texts, top_negative_texts)
        },
    );

    let spam_count = spam_sentiment_data.0;
    let sentiment = spam_sentiment_data.1;
    let top_positive_texts = spam_sentiment_data.2;
    let top_negative_texts = spam_sentiment_data.3;

    // Bangun daftar semua teks dengan skor sentimen & timestamp untuk feed display
    let all_texts: Vec<TextItem> = items
        .iter()
        .map(|rec| {
            let score = score_sentiment(&rec.text);
            let sentiment_label = classify_sentiment(score);
            let normalized_words = normalize_text(&rec.text);
            let word_refs: Vec<&str> = normalized_words.iter().map(|s| s.as_str()).collect();
            let topic = detect_topic(&word_refs).to_string();
            TextItem {
                text: rec.text.clone(),
                score,
                sentiment: sentiment_label.to_string(),
                topic,
                timestamp: rec.timestamp.clone(),
                likes: rec.likes,
                is_comment: rec.is_comment,
            }
        })
        .collect();

    // Sentiment trend harian (berdasarkan timestamp)
    let mut daily_sentiment: HashMap<String, (u64, u64, u64)> = HashMap::new();
    for item in all_texts.iter() {
        if let Some(ts) = item.timestamp.as_ref() {
            let date_str = ts.get(0..10).unwrap_or("unknown").to_string();
            let entry = daily_sentiment.entry(date_str).or_insert((0, 0, 0));
            match item.sentiment.as_str() {
                "positive" => entry.0 += 1,
                "negative" => entry.2 += 1,
                _ => entry.1 += 1,
            }
        }
    }

    let mut sentiment_trend: Vec<SentimentTrend> = daily_sentiment
        .into_iter()
        .map(|(date, (pos, neu, neg))| SentimentTrend { date, positive: pos, neutral: neu, negative: neg })
        .collect();
    sentiment_trend.sort_by(|a, b| a.date.cmp(&b.date));

    let avg_engagement_rate = if total_posts > 0 {
        ((total_likes + total_comments) as f64 / total_posts as f64) * 100.0
    } else {
        0.0
    };

    let summary = Summary {
        total_texts_analyzed: total_texts,
        total_posts,
        total_comments,
        total_likes,
        avg_engagement_rate: (avg_engagement_rate * 10.0).round() / 10.0,
        spam_comments_count: spam_count,
    };

    Ok(AnalyzeResponse {
        status: "success".to_string(),
        execution_time_ms: start.elapsed().as_millis() as u64,
        summary,
        top_keywords,
        peak_hours: vec![], // Tetap kosong untuk sekarang (akan ditambahkan nanti jika diperlukan)
        sentiment,
        sentiment_trend,
        top_positive_texts,
        top_negative_texts,
        all_texts,
    })
}
