<div class="form-group">
    <label for="name">Unit Name</label>
    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $unit->name ?? '') }}" required>
    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="form-group">
    <label for="short_code">Short Code</label>
    <input type="text" class="form-control @error('short_code') is-invalid @enderror" id="short_code" name="short_code" value="{{ old('short_code', $unit->short_code ?? '') }}">
    @error('short_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="form-group">
    <label for="description">Description</label>
    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description', $unit->description ?? '') }}</textarea>
    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="form-group">
    <div class="custom-control custom-checkbox">
        <input type="hidden" name="is_active" value="0"> {{-- Hidden field for unchecked state --}}
        <input type="checkbox" class="custom-control-input @error('is_active') is-invalid @enderror" id="is_active" name="is_active" value="1" {{ old('is_active', $unit->is_active ?? true) ? 'checked' : '' }}>
        <label class="custom-control-label" for="is_active">Is Active</label>
        @error('is_active')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<hr>
<button type="submit" class="btn btn-primary">{{ $submitButtonText ?? 'Submit' }}</button>
<a href="{{ route('manager.units.index') }}" class="btn btn-secondary">Cancel</a>
