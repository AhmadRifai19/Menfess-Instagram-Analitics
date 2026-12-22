<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRecordRequest;
use App\Http\Requests\UpdateRecordRequest;
use App\Models\Record;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RecordController extends Controller
{
    /**
     * Display a listing of the records.
     */
    public function index(Request $request): View
    {
        $records = Record::query()
            ->when($request->filled('search'), fn ($query, $term) => $query->search($term))
            ->when($request->filled('status'), fn ($query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('records.index', [
            'records' => $records,
            'search' => $request->input('search'),
            'status' => $request->input('status'),
            'total' => $records->total(),
        ]);
    }

    /**
     * Show the form for creating a new record.
     */
    public function create(): View
    {
        return view('records.create');
    }

    /**
     * Store a newly created record in storage.
     */
    public function store(StoreRecordRequest $request): RedirectResponse
    {
        Record::create($request->validated());

        return redirect()
            ->route('records.index')
            ->with('success', 'Record baru berhasil disimpan.');
    }

    /**
     * Display the specified record.
     */
    public function show(Record $record): View
    {
        return view('records.show', compact('record'));
    }

    /**
     * Show the form for editing the specified record.
     */
    public function edit(Record $record): View
    {
        return view('records.edit', compact('record'));
    }

    /**
     * Update the specified record in storage.
     */
    public function update(UpdateRecordRequest $request, Record $record): RedirectResponse
    {
        $record->update($request->validated());

        return redirect()
            ->route('records.index')
            ->with('success', 'Record berhasil diperbarui.');
    }

    /**
     * Remove the specified record from storage.
     */
    public function destroy(Record $record): RedirectResponse
    {
        $record->delete();

        return redirect()
            ->route('records.index')
            ->with('success', 'Record berhasil dihapus.');
    }
}
