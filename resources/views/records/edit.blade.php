@extends('layouts.app')
@section('title', 'Edit Record')
@section('content')
<h1>Edit Record</h1>
<p class="text-muted">Editing <strong>{{ $record->name }}</strong>.</p>

<form method="POST" action="{{ route('records.update', $record) }}">
    @csrf
    @method('PUT')
    @include('records._form')
</form>

<a href="{{ route('records.show', $record) }}" class="back-link">← Back to record</a>
@endsection
