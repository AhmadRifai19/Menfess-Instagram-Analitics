@extends('layouts.app')
@section('title', 'Add Record')
@section('content')
<h1>Add New Record</h1>
<p class="text-muted">All fields marked with * are required.</p>

<form method="POST" action="{{ route('records.store') }}">
    @csrf
    @include('records._form')
</form>

<a href="{{ route('records.index') }}" class="back-link">← Back to records</a>
@endsection
