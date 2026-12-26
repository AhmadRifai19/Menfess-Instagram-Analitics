<?php

namespace App\Http\Controllers;

use App\Models\Analysis;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * URL Rust analytics engine (lokal).
     */
    protected string $engineUrl = 'http://localhost:8080';

    /**
     * Dashboard utama: tampilkan form upload + daftar analisis.
     */
    public function index(): View
    {
        $analyses = Analysis::latest()->take(10)->get();

        // Telemetry untuk top bar dashboard
        $executionTimeMs = null;
        if ($analyses->isNotEmpty()) {
            $result = $analyses->first()->result ?? [];
            $executionTimeMs = $result['execution_time_ms'] ?? null;
        }

        return view('dashboard.index', compact('analyses', 'executionTimeMs'));
    }

    /**
     * Proses upload dataset JSON/CSV, simpan, kirim ke Rust engine, simpan hasil.
     */
    public function process(Request $request): RedirectResponse
    {
        $request->validate([
            'dataset' => ['required', 'file', 'extensions:json,csv', 'max:5000'],
        ], [
            'dataset.required' => 'File dataset wajib diunggah.',
            'dataset.extensions' => 'File harus berformat .json atau .csv.',
            'dataset.max' => 'Ukuran file maksimal 5 MB.',
        ]);

        $file = $request->file('dataset');
        $filename = 'dataset_'.time().'.'.$file->getClientOriginalExtension();

        // Simpan file ke storage/app/datasets
        $path = $file->storeAs('datasets', $filename, 'local');
        $absolutePath = storage_path('app/'.$path);

        // Panggil Rust engine
        $response = Http::timeout(30)
            ->post($this->engineUrl.'/api/analyze', [
                'file_path' => $absolutePath,
                'top_keywords_limit' => 25,
            ]);

        if ($response->failed()) {
            \Log::error('Rust Engine Error: '.$response->body());

            return redirect()
                ->route('dashboard')
                ->with('error', "Gagal menghubungi Rust Engine. Pastikan engine sudah berjalan di port 8080. (HTTP {$response->status()})");
        }

        $result = $response->json();

        if (($result['status'] ?? null) !== 'success') {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Rust engine mengembalikan error: '.($result['message'] ?? 'tidak diketahui'));
        }

        // Simpan hasil ke database
        Analysis::create([
            'dataset_name' => $file->getClientOriginalName(),
            'dataset_path' => $path,
            'result' => $result,
            'total_posts' => $result['summary']['total_posts'] ?? 0,
            'total_comments' => $result['summary']['total_comments'] ?? 0,
            'total_likes' => $result['summary']['total_likes'] ?? 0,
            'spam_count' => $result['summary']['spam_comments_count'] ?? 0,
            'engagement_rate' => $result['summary']['avg_engagement_rate'] ?? 0,
            'execution_time_ms' => $result['execution_time_ms'] ?? 0,
        ]);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Dataset berhasil dianalisis! Lihat hasil di panel sebelah kanan.');
    }

    /**
     * Tampilkan detail satu analisis + dashboard visualisasi.
     */
    public function show(Analysis $analysis): View
    {
        $result = $analysis->result ?? [];
        $summary = $result['summary'] ?? [];
        $sentiment = $result['sentiment'] ?? ['positive' => 0, 'neutral' => 0, 'negative' => 0];

        $pos = $sentiment['positive'] ?? 0;
        $neu = $sentiment['neutral'] ?? 0;
        $neg = $sentiment['negative'] ?? 0;

        $dominantSentiment = 'neutral';
        $dominantSentimentClass = 'sentiment-neu';
        $dominantSentimentColor = '#94A3B8';
        if ($pos >= $neu && $pos >= $neg && $pos > 0) {
            $dominantSentiment = 'positive';
            $dominantSentimentClass = 'sentiment-pos';
            $dominantSentimentColor = '#10B981';
        } elseif ($neg >= $neu && $neg >= $pos && $neg > 0) {
            $dominantSentiment = 'negative';
            $dominantSentimentClass = 'sentiment-neg';
            $dominantSentimentColor = '#F43F5E';
        }

        $allTexts = collect($result['all_texts'] ?? [])->values();

        // Fallback for old analyses that don't have all_texts
        if ($allTexts->isEmpty()) {
            $allTexts = collect($result['top_positive_texts'] ?? [])->map(fn ($t) => [
                'text' => $t['text'] ?? '',
                'score' => $t['score'] ?? 0,
                'sentiment' => ($t['score'] ?? 0) > 0 ? 'positive' : (($t['score'] ?? 0) < 0 ? 'negative' : 'neutral'),
                'timestamp' => null,
                'likes' => 0,
                'is_comment' => false,
            ])->merge(collect($result['top_negative_texts'] ?? [])->map(fn ($t) => [
                'text' => $t['text'] ?? '',
                'score' => $t['score'] ?? 0,
                'sentiment' => ($t['score'] ?? 0) > 0 ? 'positive' : (($t['score'] ?? 0) < 0 ? 'negative' : 'neutral'),
                'timestamp' => null,
                'likes' => 0,
                'is_comment' => false,
            ]))->values();
        }

        return view('dashboard.show', [
            'analysis' => $analysis,
            'summary' => $summary,
            'topKeywords' => collect($result['top_keywords'] ?? [])
                ->map(fn ($k) => ['word' => $k['word'], 'count' => $k['count']])
                ->values(),
            'sentiment' => $sentiment,
            'sentimentTrend' => collect($result['sentiment_trend'] ?? [])
                ->map(fn ($t) => [
                    'date' => $t['date'] ?? 'N/A',
                    'positive' => $t['positive'] ?? 0,
                    'neutral' => $t['neutral'] ?? 0,
                    'negative' => $t['negative'] ?? 0,
                ])
                ->values(),
            'topPositiveTexts' => collect($result['top_positive_texts'] ?? [])->values(),
            'topNegativeTexts' => collect($result['top_negative_texts'] ?? [])->values(),
            'allTexts' => $allTexts,
            'executionTimeMs' => $result['execution_time_ms'] ?? 0,
            'dominantSentiment' => $dominantSentiment,
            'dominantSentimentClass' => $dominantSentimentClass,
            'dominantSentimentColor' => $dominantSentimentColor,
        ]);
    }

    /**
     * Dapatkan narasi AI dari Groq API berdasarkan hasil analisis.
     * Menggunakan ringkasan statistik: sentimen, topik, kata kunci, dan kutipan teks.
     */
    public function aiInsight(): JsonResponse
    {
        // Ambil data analisis terakhir
        $latestAnalysis = Analysis::latest()->first();

        if ($latestAnalysis && $latestAnalysis->result) {
            $result = $latestAnalysis->result;
        } else {
            // Return fallback narasi jika belum ada data
            return response()->json([
                'status' => 'success',
                'narrative' => 'Belum ada data analisis. Unggah dataset terlebih dahulu untuk mendapatkan wawasan AI.',
                'model' => 'gpt-oss-120b',
            ]);
        }

        $sentiment = $result['sentiment'] ?? ['positive' => 0, 'neutral' => 0, 'negative' => 0];
        $topKeywords = $result['top_keywords'] ?? [];
        $topPositiveTexts = $result['top_positive_texts'] ?? [];
        $topNegativeTexts = $result['top_negative_texts'] ?? [];
        $totalTexts = $result['summary']['total_texts_analyzed'] ?? 0;
        $totalPosts = $result['summary']['total_posts'] ?? 0;

        $groqApiKey = env('GROQ_API_KEY');

        $response = Http::withHeaders([
            'x-groq-api-key' => $groqApiKey,
        ])->timeout(60)->post($this->engineUrl.'/api/ai-insight', [
            'sentiment' => $sentiment,
            'topics' => [],
            'top_keywords' => array_slice($topKeywords, 0, 15),
            'top_positive_texts' => array_slice($topPositiveTexts, 0, 5),
            'top_negative_texts' => array_slice($topNegativeTexts, 0, 5),
            'total_texts' => $totalTexts,
            'total_posts' => $totalPosts,
        ]);

        if ($response->failed()) {
            \Log::error('Groq AI Insight Error: ' . $response->body());
            return response()->json([
                'status' => 'error',
                'narrative' => 'Gagal menghubungi AI Insight. Pastikan GROQ_API_KEY valid dan engine berjalan.',
                'model' => 'gpt-oss-120b',
            ]);
        }

        return response()->json($response->json());
    }

    /**
     * Hapus satu analisis.
     */
    public function destroy(Analysis $analysis): RedirectResponse
    {
        $analysis->delete();

        return redirect()
            ->route("dashboard")
            ->with("success", "Analisis dihapus.");
    }
}
