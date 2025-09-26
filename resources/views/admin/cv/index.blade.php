@extends('layouts.admin')

@section('title', 'Manage CV')

@section('header-action')
<a href="{{ route('admin.cv.edit') }}" class="btn">
    <i class="fas fa-edit"></i> Edit CV
</a>
@endsection

@section('content')
<div class="cv-preview">
    <h2>Current CV</h2>
    
    @if($cv)
    <div class="cv-content">
        <div class="cv-info">
            <p><strong>Last Updated:</strong> {{ $cv->updated_at->format('d M Y H:i') }}</p>
            @if($cv->file_path)
            <p><strong>PDF File:</strong> {{ basename($cv->file_path) }}</p>
            @endif
        </div>
        
        <div class="preview-section">
            <h3>Content Preview:</h3>
            <div class="preview-content">
                {!! \Illuminate\Support\Str::limit(strip_tags($cv->content), 200) !!}
            </div>
        </div>
        
        <div class="actions">
            <a href="{{ route('admin.cv.edit') }}" class="btn">
                <i class="fas fa-edit"></i> Edit CV
            </a>
            <a href="{{ route('portfolio.cv') }}" target="_blank" class="btn btn-outline">
                <i class="fas fa-eye"></i> View Public CV
            </a>
        </div>
    </div>
    @else
    <div class="no-cv">
        <p>No CV has been created yet.</p>
        <a href="{{ route('admin.cv.edit') }}" class="btn">
            <i class="fas fa-plus"></i> Create CV
        </a>
    </div>
    @endif
</div>

<style>
.cv-preview {
    background: var(--dark-light);
    padding: 30px;
    border-radius: 10px;
}

.cv-info {
    background: var(--dark);
    padding: 15px;
    border-radius: 5px;
    margin-bottom: 20px;
}

.preview-section {
    margin-bottom: 20px;
}

.preview-content {
    background: var(--dark);
    padding: 15px;
    border-radius: 5px;
    border-left: 4px solid var(--primary);
}

.actions {
    display: flex;
    gap: 10px;
    margin-top: 20px;
}

.no-cv {
    text-align: center;
    padding: 40px;
}

.btn-outline {
    background: transparent;
    border: 1px solid var(--primary);
    color: var(--primary);
}

.btn-outline:hover {
    background: var(--primary);
    color: white;
}
</style>
@endsection