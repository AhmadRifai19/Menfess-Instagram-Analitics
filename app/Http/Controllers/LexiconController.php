<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class LexiconController extends Controller
{
    /**
     * Tampilkan kamus sentimen yang digunakan oleh Rust Engine.
     * Data diambil langsung dari konfigurasi Rust Engine (static).
     */
    public function index(): View
    {
        $lexicon = [
            'positive' => [
                'level_3' => ['mantap', 'keren', 'hebat', 'luar biasa', 'sangat bagus', 'terbaik', 'luwes', 'sehat', 'sukses'],
                'level_2' => ['bagus', 'baik', 'indah', 'cantik', 'rapi', 'asik', 'seru', 'menyenangkan', 'senang', 'bahagia', 'banget', 'great', 'nice', 'love', 'wow', 'hehe', 'haha', 'ok', 'oke'],
                'level_1' => ['suka', 'nyaman', 'cukup', 'bisa', 'baguslah', 'okeh'],
            ],
            'negative' => [
                'level_-3' => ['terburuk', 'terjelek', 'ampas', 'sampah', 'banget jelek', 'sampah banget'],
                'level_-2' => ['buruk sekali', 'jelek banget', 'parah banget', 'sangat buruk', 'sangat jelek', 'terlalu', 'ngeri', 'menakutkan', 'cemas'],
                'level_-1' => ['buruk', 'jelek', 'kecewa', 'parah', 'susah', 'mengganggu', 'berisik', 'menjengkelkan', 'jengkel', 'marah', 'kesal', 'benci', 'sad', 'duka'],
            ],
            'slang' => [
                'gk' => 'tidak',
                'ga' => 'tidak',
                'nggak' => 'tidak',
                'ngga' => 'tidak',
                'gak' => 'tidak',
                'tdk' => 'tidak',
                'bgt' => 'banget',
                'bgs' => 'bagus',
                'kyk' => 'kayak',
                'sm' => 'sama',
                'dg' => 'dengan',
                'knp' => 'kenapa',
                'tp' => 'tapi',
                'dlm' => 'dalam',
                'blm' => 'belum',
                'sdh' => 'sudah',
                'krn' => 'karena',
                'yg' => 'yang',
                'mksd' => 'maksud',
                'jg' => 'juga',
                'blh' => 'boleh',
                'iya' => 'ya',
                'iya' => 'ya',
                'ya' => 'ya',
            ],
            'negation' => ['tidak', 'jangan', 'kurang', 'bukan', 'belum', 'never', 'no'],
        ];

        return view('lexicon.index', compact('lexicon'));
    }
}
