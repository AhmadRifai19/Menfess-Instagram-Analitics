<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class BenchmarkController extends Controller
{
    /**
     * Tampilkan halaman benchmark Rust vs PHP.
     * Data dummy untuk simulasi perbandingan kecepatan.
     */
    public function index(Request $request): View
    {
        $results = [
            [
                'dataset' => 'pnm_menfess.json',
                'size' => '100 posts / 390 teks',
                'rust_time_ms' => 89,
                'php_time_ms' => 3420,
            ],
            [
                'dataset' => 'big_menfess_5k.json',
                'size' => '500 posts / 1.200 teks',
                'rust_time_ms' => 412,
                'php_time_ms' => 18500,
            ],
            [
                'dataset' => 'small_test_10.json',
                'size' => '10 posts / 35 teks',
                'rust_time_ms' => 12,
                'php_time_ms' => 285,
            ],
        ];

        return view('benchmark.index', compact('results'));
    }
}
