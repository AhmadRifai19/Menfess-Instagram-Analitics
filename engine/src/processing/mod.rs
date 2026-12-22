use std::collections::HashMap;
use std::fs;
use std::time::Instant;

use chrono::{DateTime, Utc};
use rayon::prelude::*;
use regex::Regex;
use serde_json::{Value};

use crate::models::{
    AnalyzeRequest, AnalyzeResponse, KeywordCount, PeakHour, Sentiment, Summary,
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

/// Normalisasi teks: lowercase, hapus URL/mention/hashtag/tanda baca,
/// pecah jadi token, filter stopwords.
fn normalize_text(text: &str) -> Vec<String> {
    let lower = text.to_lowercase();
    let re = Regex::new(r"https?|www\.|@\w+|\w+\.+").unwrap();
    let cleaned = re.replace_all(&lower, " ");
    cleaned
        .split(|c: char| !c.is_alphanumeric())
        .filter(|w| w.len() > 1 && !STOPWORDS.contains(w))
        .map(|s| s.to_string())
        .collect()
}

fn is_spam(text: &str) -> bool {
    static RE: std::sync::OnceLock<Regex> = std::sync::OnceLock::new();
    let re = RE.get_or_init(|| Regex::new(SPAM_PATTERN).unwrap());
    re.is_match(text)
}

/// Slang normalisasi & penanganan negasi lexicon-based
fn classify_sentiment(text: &str) -> &'static str {
    let lower = text.to_lowercase();
    
    // Normalisasi slang sederhana
    let normalized = lower
        .replace("gk", "tidak")
        .replace("ga", "tidak")
        .replace("nggak", "tidak")
        .replace("bgt", "banget")
        .replace("bgs", "bagus");

    let words: Vec<&str> = normalized.split_whitespace().collect();
    let mut score = 0i32;

    let pos_words = [
        "senang", "bahagia", "asik", "seru", "nice", "love", "mantap", "keren",
        "suka", "hehe", "haha", "good", "great", "wow", "bagus", "banget",
    ];
    let neg_words = [
        "benci", "buruk", "jelek", "marah", "kesal", "garing", "sad",
        "terlalu", "berisik", "kecewa", "parah", "anjir", "anjing",
    ];

    let mut i = 0;
    while i < words.len() {
        let w = words[i];
        let mut multiplier = 1i32;

        // Cek penanganan negasi (misal: "tidak bagus")
        if w == "tidak" || w == "jangan" || w == "kurang" {
            multiplier = -1;
            if i + 1 < words.len() {
                i += 1;
                let next_w = words[i];
                if pos_words.contains(&next_w) {
                    score += -1 * multiplier;
                } else if neg_words.contains(&next_w) {
                    score += 1 * multiplier;
                }
            }
            i += 1;
            continue;
        }

        if pos_words.contains(&w) {
            score += 1;
        } else if neg_words.contains(&w) {
            score -= 1;
        }
        i += 1;
    }

    if score > 0 {
        "positive"
    } else if score < 0 {
        "negative"
    } else {
        "neutral"
    }
}

struct ParsedRecord {
    text: String,
    timestamp: Option<DateTime<Utc>>,
    likes: u64,
    is_comment: bool,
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

                if !caption.is_empty() {
                    results.push(ParsedRecord {
                        text: caption,
                        timestamp,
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

                            if !text.is_empty() {
                                results.push(ParsedRecord {
                                    text,
                                    timestamp: c_ts,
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

    // Paralel: keyword counting (posts saja) & deteksi spam + sentiment
    let (top_keywords, spam_sentiment) = rayon::join(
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

            let (mut pos, mut neu, mut neg) = (0u64, 0u64, 0u64);
            for r in items.iter() {
                match classify_sentiment(&r.text) {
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
            (spam_count, sentiment)
        },
    );

    let (top_keywords, (spam_count, sentiment)) = (top_keywords, spam_sentiment);

    // Peak hours (WIB = UTC+7)
    let mut hour_counts: [u64; 24] = [0; 24];
    let mut hour_post_counts: [u64; 24] = [0; 24];
    let mut hour_comment_sums: [u64; 24] = [0; 24];

    for rec in items.iter() {
        if let Some(ts) = rec.timestamp {
            let secs = ts.timestamp();
            let wib_secs = ((secs + 7 * 3600) % 86400 + 86400) % 86400;
            let h = (wib_secs / 3600) as usize;
            hour_counts[h] += 1;
            if rec.is_comment {
                hour_comment_sums[h] += 1;
            } else {
                hour_post_counts[h] += 1;
            }
        }
    }

    let peak_hours: Vec<PeakHour> = (0..24)
        .into_iter()
        .filter_map(|h| {
            if hour_counts[h] > 0 {
                let avg = if hour_post_counts[h] > 0 {
                    hour_comment_sums[h] as f64 / hour_counts[h] as f64
                } else {
                    0.0
                };
                Some(PeakHour {
                    hour: h as u8,
                    post_count: hour_counts[h],
                    avg_comments: (avg * 10.0).round() / 10.0,
                })
            } else {
                None
            }
        })
        .collect();

    let avg_engagement_rate = if total_posts > 0 {
        ((total_likes + total_comments) as f64 / total_posts as f64) * 100.0
    } else {
        0.0
    };

    let summary = Summary {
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
        peak_hours,
        sentiment,
    })
}
