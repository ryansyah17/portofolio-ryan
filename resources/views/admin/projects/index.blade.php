@extends('layouts.admin')

@section('title', 'Manage Projects')

@section('header-action')
<a href="{{ route('admin.projects.create') }}" class="btn">
    <i class="fas fa-plus"></i> Add Project
</a>
@endsection

@section('content')
<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Order</th>
                <th>Image</th>
                <th>Title</th>
                <th>Description</th>
                <th>Links</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($projects as $project)
            <tr>
                <td>{{ $project->order }}</td>
                <td>
                    @if($project->image)
                    <img src="{{ asset('storage/' . $project->image) }}" alt="{{ $project->title }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;">
                    @else
                    <span>No Image</span>
                    @endif
                </td>
                <td>{{ $project->title }}</td>
                <td>{{ Str::limit($project->description, 50) }}</td>
                <td>
                    @if($project->playstore_link) <i class="fab fa-google-play"></i> @endif
                    @if($project->appstore_link) <i class="fab fa-apple"></i> @endif
                    @if($project->web_link) <i class="fas fa-globe"></i> @endif
                </td>
                <td>
                    <span class="status {{ $project->is_active ? 'active' : 'inactive' }}">
                        {{ $project->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td class="actions">
                    <a href="{{ route('admin.projects.edit', $project) }}" class="action-btn edit-btn">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="action-btn delete-btn" onclick="return confirm('Are you sure?')">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<style>
.status {
    padding: 5px 10px;
    border-radius: 15px;
    font-size: 0.8rem;
    font-weight: bold;
}

.status.active {
    background: var(--success);
    color: white;
}

.status.inactive {
    background: var(--danger);
    color: white;
}

img {
    max-width: 100%;
    height: auto;
}
</style>
@endsection