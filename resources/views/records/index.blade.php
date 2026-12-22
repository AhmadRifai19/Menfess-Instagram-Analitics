@extends('layouts.app')
@section('title', 'Data Records')
@section('content')
<div class="page-header">
    <div>
        <h1>Data Records</h1>
        <p>Total: {{ $total }} record{{ $total !== 1 ? 's' : '' }}</p>
    </div>
    <a href="{{ route('records.create') }}" class="btn btn-primary">+ Add Record</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<form method="GET" class="filter-bar">
    <input type="text" name="search" value="{{ $search }}" placeholder="Search by name or description..." class="input">
    <select name="status" class="input">
        <option value="">All statuses</option>
        @foreach(Record::STATUSES as $status)
            <option value="{{ $status }}" @selected($status === $status)>{{ ucfirst($status) }}</option>
        @endforeach
    </select>
    <button type="submit" class="btn">Filter</button>
</form>

@if($search || $status)
    <a href="{{ route('records.index') }}" class="clear-filters">Clear filters</a>
@endif

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
                <th class="text-right">Value</th>
                <th>Status</th>
                <th>Created</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($records as $record)
                <tr>
                    <td>{{ $record->id }}</td>
                    <td><strong>{{ $record->name }}</strong></td>
                    <td class="td-desc">{{ Str::limit($record->description, 50) }}</td>
                    <td class="text-right">${{ number_format((float) $record->value, 2) }}</td>
                    <td><span class="badge badge-{{ $record->status }}">{{ ucfirst($record->status) }}</span></td>
                    <td>{{ $record->created_at->format('M d, Y') }}</td>
                    <td class="row-actions">
                        <a href="{{ route('records.edit', $record) }}" class="btn btn-sm">Edit</a>
                        <form action="{{ route('records.destroy', $record) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus record ini?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="empty">No records found. <a href="{{ route('records.create') }}">Add one now</a>.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($records->hasPages())
    <div class="pagination">
        {{ $records->links() }}
    </div>
@endif
@endsection
