@extends('layouts.admin')

@section('title', 'Create Project')

@section('content')
<div class="form-container">
    <form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="form-group">
            <label for="title">Project Title *</label>
            <input type="text" name="title" id="title" value="{{ old('title') }}" required>
        </div>
        
        <div class="form-group">
            <label for="description">Description *</label>
            <textarea name="description" id="description" required>{{ old('description') }}</textarea>
        </div>
        
        <div class="form-group">
            <label for="image">Project Image</label>
            <input type="file" name="image" id="image" accept="image/*">
        </div>
        
        <div class="form-group">
            <label for="playstore_link">Play Store Link</label>
            <input type="url" name="playstore_link" id="playstore_link" value="{{ old('playstore_link') }}">
        </div>
        
        <div class="form-group">
            <label for="appstore_link">App Store Link</label>
            <input type="url" name="appstore_link" id="appstore_link" value="{{ old('appstore_link') }}">
        </div>
        
        <div class="form-group">
            <label for="web_link">Website Link</label>
            <input type="url" name="web_link" id="web_link" value="{{ old('web_link') }}">
        </div>
        
        <div class="form-group">
            <label for="order">Display Order</label>
            <input type="number" name="order" id="order" value="{{ old('order', 0) }}">
        </div>
        
        <div class="form-group">
            <label>
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                Active Project
            </label>
        </div>
        
        <button type="submit" class="btn">Create Project</button>
        <a href="{{ route('admin.projects.index') }}" class="btn btn-outline">Cancel</a>
    </form>
</div>

<style>
.btn-outline {
    background: transparent;
    border: 1px solid var(--primary);
    color: var(--primary);
    margin-left: 10px;
}

.btn-outline:hover {
    background: var(--primary);
    color: white;
}

input[type="checkbox"] {
    width: auto;
    margin-right: 10px;
}
</style>
@endsection