use std::collections::HashMap;
use std::fs;

use chrono::{DateTime, Utc};
use rayon::prelude::*;
use regex::Regex;
use serde_json::Value;

use crate::models::{
    AnalyzeRequest, AnalyzeResponse, KeywordCount, PeakHour, Sentiment, Summary,
};

/// Stopwords for Indonesian + slang (menfess context)
const STOPWORDS: &[&str] = &[
    "yg", "yang", "gk", "gak", "ga", "min", "nya", "pun", "itu", "ini",
    "dengan", "dan", "atau", "tapi", "tidak", "saya", "kamu", "ia", "dia",
    "di", "ke", "ya", "oh", "hmm", "kok", "penipuan", "judi", "slot",
];

/// Spam patterns (judol, pinjol, penipuan, dll.)
const SPAM_PATTERN: &str =
    r"(?i)(judol|slot\s?(gacor|gudang slot|rtp|jackpot)|pinjol|online judi|pinjam\s+cepat|top\s?up\s?murah|situs\s?slot|link\s?(slot|judi)|daftar\s?(slot|akun\s?judi)|gampang\s?menang|prediksi\s?angka|omg\b)";

fn normalize_text(text: &str) -> Vec<String> {
    let lower = text.to_lowercase();
    let re = Regex::new(r"https?|www\.|@\w+|\w+\.+").unwrap();
    let cleaned = re.replace_all(&lower, " ");
    cleaned
        .split(|c: char| !c.is_alphanumeric())
        .filter(|w| w.len() > 1 && !STOPWORDS.contains(&w))
        .map(|s| s.to_string())
        .collect()
}

fn is_spam(text: &str) -> bool {
    static RE: std::sync::OnceLock<Regex> = std::sync::OnceLock::new();
    let re = RE.get_or_init(|| Regex::new(SPAM_PATTERN).unwrap());
    re.is_match(text)
}

fn classify_sentiment(text: &str) -> &'static str {
    let lower = text.to_lowercase();
    let pos_hits = ["senang", "bahagia", "asik", "seru", "nice", "love", "mantap", "keren", "suka", "hehe", "haha"]
        .iter()
        .filter(|w| lower.contains(*w))
        .count();
    let neg_hits = ["benci", "buruk", "jelek", "marah", "kesal", "garing", "ngak", "gk", "ga"]
        .iter()
        .filter(|w| lower.contains(*w))
        .count();

    if pos_hits > neg_hits {
        "positive"
    } else if neg_hits > pos_hits {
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

fn parse_dataset(file_path: &str) -> Result<Vec<ParsedRecord>, String> {
    let data = fs::read_to_string(file_path)
        .map_err(|e| format!("Failed to read file '{file_path}': {e}"))?;
    let json: Value =
        serde_json::from_str(&data).map_err(|e| format!("Invalid JSON: {e}"))?;

    let mut results = Vec::new();
    walk(&json, &mut results);
    Ok(results)
}

fn walk(node: &Value, out: &mut Vec<ParsedRecord>) {
    match node {
        Value::Object(map) => {
            let caption = map.get("caption").and_then(|v| v.as_str()).unwrap_or("").to_string();
            let text = map
                .get("text")
                .and_then(|v| v.as_str())
                .unwrap_or(&caption)
                .to_string();

            let likes = map.get("like_count").and_then(|v| v.as_i64()).unwrap_or(0) as u64;

            let ts = map
                .get("timestamp")
                .and_then(|v| v.as_i64())
                .or_else(|| map.get("time").and_then(|v| v.as_i64()));

            let is_comment = map.get("comment").is_some()
                || map.get("is_comment").and_then(|v| v.as_bool()).unwrap_or(false);

            if !text.is_empty() || is_comment {
                out.push(ParsedRecord {
                    text,
                    timestamp: ts.and_then(|t| DateTime::from_timestamp(t, 0)),
                    likes,
                    is_comment,
                });
            }

            for v in map.values() {
                walk(v, out);
            }
        }
        Value::Array(arr) => {
            for item in arr {
                walk(item, out);
            }
        }
        _ => {}
    }
}

pub async fn analyze_dataset(req: &AnalyzeRequest) -> Result<AnalyzeResponse, String> {
    let start = std::time::Instant::now();

    let items = parse_dataset(&req.file_path)?;

    // Split work: keyword counting (posts only) runs in parallel with metrics.
    let (top_keywords, metrics) = rayon::join(
        || {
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
            sorted.into_iter().take(req.top_keywords_limit).map(|(word, count)| KeywordCount { word, count }).collect()
        },
        || {
            let total_posts = items.iter().filter(|r| !r.is_comment).count() as u64;
            let total_comments = items.iter().filter(|r| r.is_comment).count() as u64;
            let total_likes: u64 = items.iter().map(|r| r.likes).sum();

            let spam_count = items.par_iter().filter(|r| is_spam(&r.text)).count() as u64;

            let sentiment: Sentiment = {
                let mut pos = 0u64;
                let mut neu = 0u64;
                let mut neg = 0u64;
                for r in items.iter() {
                    match classify_sentiment(&r.text) {
                        "positive" => pos += 1,
                        "negative" => neg += 1,
                        _ => neu += 1,
                    }
                }
                Sentiment { positive: pos, neutral: neu, negative: neg }
            };

            // Peak hours (WIB = UTC+7)
            let mut hour_counts: [u64; 24] = [0; 24];
            let mut hour_post_counts: [u64; 24] = [0; 24];
            let mut hour_comment_sums: [u64; 24] = [0; 24];

            for rec in items.iter() {
                if let Some(ts) = rec.timestamp {
                    // Convert UTC timestamp to WIB (UTC+7) hour
                    let wib_rough = ((ts.timestamp() + 7 * 3600) % 86400 + 86400) % 86400;
                    let h = (wib_rough / 3600) as usize;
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

            (total_posts, total_comments, total_likes, spam_count, sentiment, peak_hours)
        },
    );

    let (total_posts, total_comments, total_likes, spam_count, sentiment, peak_hours) = metrics;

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
