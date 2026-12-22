@php
    $isEdit = isset($record->exists) && $record->exists;
@endphp

<div class="grid-2">
    <div class="form-row">
        <label class="form-label">Name <span class="req">*</span></label>
        <input type="text" name="name" class="form-input" value="{{ old('name') ?? (isset($record->name) ? $record->name : '') }}" placeholder="e.g. Record A" required>
        @error('name')
            <span class="form-error">{{ $message }}</span>
        @enderror
        <span class="form-text">Huruf, angka, spasi, tanda hubung, dan underscore. Maksimal 150 karakter.</span>
    </div>

    <div class="form-row">
        <label class="form-label">Status <span class="req">*</span></label>
        <select name="status" class="form-input" required>
            @foreach(Record::STATUSES as $status)
                <option value="{{ $status }}" {{ old('status') ?? (isset($record->status) ? $record->status : 'active') === $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
        @error('status')
            <span class="form-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-row" style="grid-column: 1 / -1;">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-input" rows="4" placeholder="Optional description...">{{ old('description') ?? (isset($record->description) ? $record->description : '') }}</textarea>
        @error('description')
            <span class="form-error">{{ $message }}</span>
        @enderror
        <span class="form-text">Maksimal 2000 karakter.</span>
    </div>

    <div class="form-row" style="grid-column: 1 / -1;">
        <label class="form-label">Value <span class="req">*</span></label>
        <input type="number" step="0.01" min="0" name="value" class="form-input" value="{{ old('value') ?? (isset($record->value) ? $record->value : 0) }}" placeholder="0.00" required>
        @error('value')
            <span class="form-error">{{ $message }}</span>
        @enderror
        <span class="form-text">Nilai numerik, tidak boleh negatif.</span>
    </div>
</div>

<div class="form-actions">
    @if($isEdit)
        <button type="submit" class="btn btn-primary">Update Record</button>
        <a href="{{ route('records.index') }}" class="btn">Cancel</a>
    @else
        <button type="submit" class="btn btn-primary">Save Record</button>
        <a href="{{ route('records.index') }}" class="btn">Cancel</a>
    @endif
</div>
