<?php

namespace App\Http\Controllers;

use App\Models\Analysis;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class HistoryController extends Controller
{
    public function index(): View
    {
        $analyses = Analysis::latest()->paginate(20);

        return view('history.index', compact('analyses'));
    }

    public function destroy(Request $request, Analysis $analysis): RedirectResponse
    {
        $analysis->delete();

        return redirect()
            ->route('history.index')
            ->with('success', 'Analisis berhasil dihapus.');
    }
}
