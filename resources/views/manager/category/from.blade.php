<div class="form-group">
    <label for="category_name">Category Name</label>
    <input type="text" class="form-control @error('category_name') is-invalid @enderror" id="category_name" name="category_name" value="{{ old('category_name', $category->category_name ?? '') }}" required>
    @error('category_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<hr>
<button type="submit" class="btn btn-primary">{{ $submitButtonText ?? 'Submit' }}</button>
<a href="{{ route('manager.categories.index') }}" class="btn btn-secondary">Cancel</a>
