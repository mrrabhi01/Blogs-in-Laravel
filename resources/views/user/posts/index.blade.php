@extends('user.layouts.app')

@section('title', 'My Posts')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>My Posts</h2>
    <a href="{{ route('user.posts.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Create New Post
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Approval</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($posts as $post)
                        <tr>
                            <td>
                                <a href="{{ route('user.posts.show', $post) }}" class="text-decoration-none">
                                    {{ $post->title }}
                                </a>
                            </td>
                            <td>{{ $post->category->name }}</td>
                            <td>
                                <span class="badge bg-{{ $post->status === 'published' ? 'success' : 'warning' }}">
                                    {{ ucfirst($post->status) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $post->approval_status === 'approved' ? 'success' : ($post->approval_status === 'rejected' ? 'danger' : 'warning') }}">
                                    {{ ucfirst($post->approval_status) }}
                                </span>
                            </td>
                            <td>{{ $post->created_at->format('M d, Y') }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('user.posts.show', $post) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @if($post->approval_status !== 'approved')
                                        <a href="{{ route('user.posts.edit', $post) }}" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    @endif
                                    @if($post->approval_status !== 'approved')
                                        <form method="POST" action="{{ route('user.posts.destroy', $post) }}" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this post?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <i class="fas fa-newspaper fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">No posts yet</h5>
                                <p class="text-muted">Create your first post to get started!</p>
                                <a href="{{ route('user.posts.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus me-2"></i>Create Your First Post
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="d-flex justify-content-center">
            {{ $posts->links() }}
        </div>
    </div>
</div>
@endsection
