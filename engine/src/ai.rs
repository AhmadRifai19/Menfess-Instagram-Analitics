use serde::{Deserialize, Serialize};
use serde_json::json;

#[derive(Debug, Deserialize)]
pub struct AiInsightRequest {
    pub sentiment: crate::models::Sentiment,
    #[serde(default)]
    pub topics: Vec<String>,
    pub top_keywords: Vec<crate::models::KeywordCount>,
    pub top_positive_texts: Vec<crate::models::TextSentiment>,
    pub top_negative_texts: Vec<crate::models::TextSentiment>,
    pub total_texts: u64,
    pub total_posts: u64,
}

#[derive(Debug, Serialize)]
pub struct AiInsightResponse {
    pub status: String,
    pub narrative: String,
    pub model: String,
}

const GROQ_ENDPOINT: &str = "https://api.groq.com/openai/v1/chat/completions";
const GROQ_MODEL: &str = "llama-3.1-8b-instant";

fn build_system_prompt() -> String {
    "Kamu adalah analis data media sosial berbahasa Indonesia. Tugasmu adalah menjelaskan tren opini publik dari sebuah komunitas Instagram (menfess kampus) berdasarkan statistik yang diberikan (sentiment, topik, kata kunci, kutipan teks positif/negatif).\n\nAturan:\n1. Tulis 1-2 paragraf narasi dalam bahasa Indonesia yang mudah dipahami orang awam (gaya seperti ringkasan berita atau presentasi, bukan daftar teknis).\n2. Jelaskan apa yang sedang dirasakan/dikatakan masyarakat: topik dominan, suasana hati (sentimen), dan alasan di baliknya berdasarkan kutipan.\n3. Sebutkan kata kunci utama dan topik apa yang paling banyak dibicarakan.\n4. Jika ada sentimen negatif yang kuat, jelaskan apa yang sedang membuat warga kecewa/mengkritik (misal fasilitas, akademik).\n5. Jangan membuat klaim yang tidak didukung data. Jika datanya sedikit, sebutkan hal itu.\n6. Panjang total maksimal 200 kata. Gunakan kalimat pendek dan jelas.\n7. Hindari jargon teknis. Gunakan bahasa kasual-formal yang sopan."
        .to_string()
}

fn build_user_prompt(req: &AiInsightRequest) -> String {
    let mut pos_samples: Vec<String> = req
        .top_positive_texts
        .iter()
        .map(|t| format!("\"{}\"", t.text))
        .collect();
    let mut neg_samples: Vec<String> = req
        .top_negative_texts
        .iter()
        .map(|t| format!("\"{}\"", t.text))
        .collect();
    if pos_samples.is_empty() {
        pos_samples.push("(tidak ada kutipan kuat)".into());
    }
    if neg_samples.is_empty() {
        neg_samples.push("(tidak ada kutipan kuat)".into());
    }

    let keywords: Vec<String> = req
        .top_keywords
        .iter()
        .take(10)
        .map(|k| format!("{} ({}x)", k.word, k.count))
        .collect();

    format!(
        "Berikut statistik data yang perlu kamu jelaskan:\n\n\
         Total teks dianalisis: {}\n\
         Total posting: {}\n\n\
         SENTIMEN:\n\
         - Positif: {}\n\
         - Netral: {}\n\
         - Negatif: {}\n\n\
         TOPIK YANG TERDETEKSI: {}\n\n\
         KATA KUNCI UTAMA: {}\n\n\
         KUTIPAN POSITIF TERATAS:\n{}\n\n\
         KUTIPAN NEGATIF TERATAS:\n{}\n\n\
         Silakan jelaskan statistik di atas dalam narasi bahasa Indonesia.",
        req.total_texts,
        req.total_posts,
        req.sentiment.positive,
        req.sentiment.neutral,
        req.sentiment.negative,
        req.topics.join(", "),
        keywords.join(", "),
        pos_samples.join("\n"),
        neg_samples.join("\n")
    )
}

pub async fn fetch_ai_insight(
    req: &AiInsightRequest,
    api_key: &str,
) -> Result<AiInsightResponse, String> {
    if api_key.is_empty() {
        return Err("GROQ_API_KEY tidak diset".into());
    }

    let client = reqwest::Client::new();
    let body = json!({
        "model": GROQ_MODEL,
        "messages": [
            { "role": "system", "content": build_system_prompt() },
            { "role": "user", "content": build_user_prompt(req) }
        ],
        "temperature": 0.4,
        "max_tokens": 512
    });

    let res = client
        .post(GROQ_ENDPOINT)
        .header("Authorization", format!("Bearer {}", api_key))
        .json(&body)
        .timeout(std::time::Duration::from_secs(45))
        .send()
        .await
        .map_err(|e| format!("Gagal memanggil Groq: {e}"))?;

    let status = res.status();
    let text = res
        .text()
        .await
        .map_err(|e| format!("Gagal baca response Groq: {e}"))?;

    if !status.is_success() {
        return Err(format!(
            "Groq API error {}: {}",
            status.as_str(),
            &text[..text.len().min(400)]
        ));
    }

    let parsed: serde_json::Value =
        serde_json::from_str(&text).map_err(|e| format!("Groq response bukan JSON: {e}"))?;

    let narrative = parsed
        .pointer("/choices/0/message/content")
        .and_then(|v| v.as_str())
        .map(|s| s.trim().to_string())
        .ok_or_else(|| "Groq tidak mengembalikan narasi (format tak terduga)".to_string())?;

    Ok(AiInsightResponse {
        status: "success".into(),
        narrative,
        model: GROQ_MODEL.to_string(),
    })
}
