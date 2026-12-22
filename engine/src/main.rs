#![allow(unused_crate_dependencies)]
mod models;
mod processing;

use axum::{
    http::StatusCode,
    routing::{get, post},
    Json, Router,
};
use std::sync::Arc;
use tokio::signal;

use models::{AnalyzeRequest, AnalyzeResponse};
use processing::analyze_dataset;

#[derive(Clone)]
struct AppState;

#[tokio::main]
async fn main() {
    let state = AppState;

    let app = Router::new()
        .route("/api/health", get(health_endpoint))
        .route("/api/analyze", post(analyze_endpoint))
        .with_state(Arc::new(state));

    let listener = tokio::net::TcpListener::bind("127.0.0.1:8080")
        .await
        .expect("failed to bind port 8080");

    println!("🔥 Menfess Analytics Engine running on http://127.0.0.1:8080");
    println!("   API Endpoint: POST /api/analyze");

    axum::serve(listener, app.into_make_service())
        .with_graceful_shutdown(async {
            let _ = signal::ctrl_c().await;
            println!("\n👋 Engine shutting down gracefully...");
        })
        .await
        .expect("server failed");
}

async fn health_endpoint() -> &'static str {
    "engine-alive"
}

async fn analyze_endpoint(
    Json(req): Json<AnalyzeRequest>,
) -> Result<Json<AnalyzeResponse>, (StatusCode, String)> {
    match analyze_dataset(&req).await {
        Ok(response) => Ok(Json(response)),
        Err(e) => Err((StatusCode::INTERNAL_SERVER_ERROR, e)),
    }
}
