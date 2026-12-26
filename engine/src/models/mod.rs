use serde::{Deserialize, Serialize};

#[derive(Debug, Deserialize)]
pub struct AnalyzeRequest {
    pub file_path: String,
    #[serde(default = "default_top_keywords_limit")]
    pub top_keywords_limit: usize,
}

fn default_top_keywords_limit() -> usize {
    20
}

#[derive(Debug, Serialize)]
pub struct AnalyzeResponse {
    pub status: String,
    pub execution_time_ms: u64,
    pub summary: Summary,
    pub top_keywords: Vec<KeywordCount>,
    pub peak_hours: Vec<PeakHour>,
    pub sentiment: Sentiment,
    /// Per-text sentiment trend for line/area chart (daily buckets)
    pub sentiment_trend: Vec<SentimentTrend>,
    /// Top 5 most positive texts with scores
    pub top_positive_texts: Vec<TextSentiment>,
    /// Top 5 most negative texts with scores
    pub top_negative_texts: Vec<TextSentiment>,
    /// All analyzed texts with sentiment scores and timestamps for feed display
    pub all_texts: Vec<TextItem>,
}

#[derive(Debug, Serialize)]
pub struct Summary {
    pub total_texts_analyzed: u64,
    pub total_posts: u64,
    pub total_comments: u64,
    pub total_likes: u64,
    pub avg_engagement_rate: f64,
    pub spam_comments_count: u64,
}

#[derive(Debug, Serialize, Deserialize)]
pub struct KeywordCount {
    pub word: String,
    pub count: u64,
}

#[derive(Debug, Serialize)]
pub struct PeakHour {
    pub hour: u8,
    pub post_count: u64,
    pub avg_comments: f64,
}

#[derive(Debug, Serialize, Deserialize)]
pub struct Sentiment {
    pub positive: u64,
    pub neutral: u64,
    pub negative: u64,
}

#[derive(Debug, Serialize)]
pub struct SentimentTrend {
    pub date: String,
    pub positive: u64,
    pub neutral: u64,
    pub negative: u64,
}

#[derive(Debug, Serialize, Deserialize)]
pub struct TextSentiment {
    pub text: String,
    pub score: i32,
}

#[derive(Debug, Serialize)]
pub struct TextItem {
    pub text: String,
    pub score: i32,
    pub sentiment: String,
    pub topic: String,
    pub timestamp: Option<String>,
    pub likes: u64,
    pub is_comment: bool,
}
