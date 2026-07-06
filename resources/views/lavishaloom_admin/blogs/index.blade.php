@extends('lavishaloom_admin.layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-6">
            <h2 class="fw-bold">Blog Management</h2>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('lavishaloom_admin.blogs.create') }}" class="btn btn-dark me-2">
                <i class="bi bi-plus-lg"></i> Create New Blog
            </a>
            <form action="{{ route('lavishaloom_admin.blogs.dummyPublish') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-outline-success">
                    <i class="bi bi-lightning-fill"></i> Publish Dummy Blog
                </button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Title</th>
                        <th>Featured</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($blogs as $blog)
                        <tr>
                            <td>
                                <div class="fw-600">{{ $blog->title }}</div>
                                <small class="text-muted">{{ Str::limit($blog->excerpt, 60) }}</small>
                            </td>
                            <td>
                                @if($blog->is_featured)
                                    <span class="badge bg-warning">Featured</span>
                                @else
                                    <span class="badge bg-secondary">Regular</span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('lavishaloom_admin.blogs.toggle', $blog->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-sm {{ $blog->is_active ? 'btn-success' : 'btn-danger' }}">
                                        {{ $blog->is_active ? 'Active' : 'Inactive' }}
                                    </button>
                                </form>
                            </td>
                            <td>
                                <small class="text-muted">{{ $blog->created_at->format('d M Y') }}</small>
                            </td>
                            <td>
                                <a href="{{ route('lavishaloom_admin.blogs.edit', $blog->id) }}" class="btn btn-sm btn-primary">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <form action="{{ route('lavishaloom_admin.blogs.destroy', $blog->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                No blogs found. <a href="{{ route('lavishaloom_admin.blogs.create') }}">Create one</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($blogs->hasPages())
        <div class="mt-4">
            {{ $blogs->links() }}
        </div>
    @endif
</div>

<style>
    .fw-600 {
        font-weight: 600;
    }
    
    .table-hover tbody tr:hover {
        background-color: #f8f9fa;
    }
</style>
@endsection
