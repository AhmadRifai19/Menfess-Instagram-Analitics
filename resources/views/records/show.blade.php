@extends('layouts.app')
@section('title', 'Record Details')
@section('content')
<div class="page-header">
    <h1>Record Details</h1>
    <span>ID: {{ $record->id }}</span>
</div>

<div class="container">
    <div class="row">
        <div class="col-md-4">
            <div style="background: #f8fafc; padding: 1.5rem; border-radius: 8px; border: 1px solid #e2e8f0;">
                <h3>Name</h3>
                <p style="font-size: 1.5rem; font-weight: 700; color: #1e293b;">{{ $record->name }}</p>
                <p class="text-muted small">ID: #{{ $record->id }}</p>
            </div>

            <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid #e2e8f0;">
                <h3>Description</h3>
                <p class="text-muted">{{ Str::limit($record->description, 100) }}</p>
            </div>

            <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid #e2e8f0;">
                <h3>Value</h3>
                <p style="font-size: 1.25rem; color: #059669;">{{ number_format($record->value, 2) }}</p>
            </div>

            <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid #e2e8f0;">
                <h3>Status</h3>
                <span class="badge badge-{{ $record->status }}">{{ ucfirst($record->status) }}</span>
            </div>

            <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid #e2e8f0;">
                <h3>Created</h3>
                <p>{{ $record->created_at->format('d F Y, H:i') }}</p>
            </div>
        </div>

        <div class="col-md-8">
            <h3>Description</h3>
            <p class="text-muted">{{ Str::limit($record->description, 500) }}</p>

            <h3>Value</h3>
            <p style="font-size: 1.1rem; color: #059669;">{{ number_format($record->value, 2) }}</p>

            <h3>Status</h3>
            <p><span class="badge badge-{{ $record->status }}">{{ ucfirst($record->status) }}</span></p>

            <h3>Timeline</h3>
            <p>{{ $record->created_at->format('d M Y') }} • <small>Record created</small></p>
        </div>
    </div>
</div>

<div style="margin-top: 2rem;">
    <a href="{{ route('records.edit', $record) }}" class="btn btn-primary">Edit Record</a>
    <form action="{{ route('records.destroy', $record) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus record ini?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Delete Record</button>
    </form>
    <a href="{{ route('records.index') }}" class="btn">← Back to List</a>
</div>
@endsection
