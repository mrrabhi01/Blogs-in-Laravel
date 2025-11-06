@extends('user.layouts.app')

@section('title', 'View Post')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>View Post</h2>
    <div>
        @if($post->approval_status !== 'approved')
            <a href="{{ route('user.posts.edit', $post) }}" class="btn btn-warning me-2">
                <i class="fas fa-edit me-2"></i>Edit
            </a>
        @endif
        <a href="{{ route('user.posts.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Posts
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            @if($post->featured_image)
                <img src="{{ asset('storage/' . $post->featured_image) }}" class="card-img-top" alt="{{ $post->title }}" style="height: 300px; object-fit: cover;">
            @endif
            <div class="card-body">
                <div class="mb-3">
                    <span class="badge bg-primary">{{ $post->category->name }}</span>
                    <span class="badge bg-{{ $post->status === 'published' ? 'success' : 'warning' }} ms-2">
                        {{ ucfirst($post->status) }}
                    </span>
                    <span class="badge bg-{{ $post->approval_status === 'approved' ? 'success' : ($post->approval_status === 'rejected' ? 'danger' : 'warning') }} ms-2">
                        {{ ucfirst($post->approval_status) }}
                    </span>
                </div>
                
                <h1 class="h3 mb-4">{{ $post->title }}</h1>
                
                @if($post->excerpt)
                    <div class="lead mb-4">{{ $post->excerpt }}</div>
                @endif

                <div class="content">
                    {!! $post->content !!}
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Post Details</h6>
            </div>
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-4">Title:</dt>
                    <dd class="col-sm-8">{{ $post->title }}</dd>
                    
                    <dt class="col-sm-4">Category:</dt>
                    <dd class="col-sm-8">{{ $post->category->name }}</dd>
                    
                    <dt class="col-sm-4">Status:</dt>
                    <dd class="col-sm-8">
                        <span class="badge bg-{{ $post->status === 'published' ? 'success' : 'warning' }}">
                            {{ ucfirst($post->status) }}
                        </span>
                    </dd>
                    
                    <dt class="col-sm-4">Approval:</dt>
                    <dd class="col-sm-8">
                        <span class="badge bg-{{ $post->approval_status === 'approved' ? 'success' : ($post->approval_status === 'rejected' ? 'danger' : 'warning') }}">
                            {{ ucfirst($post->approval_status) }}
                        </span>
                    </dd>
                    
                    <dt class="col-sm-4">Created:</dt>
                    <dd class="col-sm-8">{{ $post->created_at->format('M d, Y H:i') }}</dd>
                    
                    <dt class="col-sm-4">Updated:</dt>
                    <dd class="col-sm-8">{{ $post->updated_at->format('M d, Y H:i') }}</dd>
                </dl>

                @if($post->approval_status === 'pending')
                    <div class="alert alert-info">
                        <i class="fas fa-clock me-2"></i>
                        <strong>Pending Approval:</strong> Your post is waiting for admin approval.
                    </div>
                @elseif($post->approval_status === 'rejected')
                    <div class="alert alert-danger">
                        <i class="fas fa-times me-2"></i>
                        <strong>Rejected:</strong> Your post was not approved by the admin.
                    </div>
                @elseif($post->approval_status === 'approved')
                    <div class="alert alert-success">
                        <i class="fas fa-check me-2"></i>
                        <strong>Approved:</strong> Your post has been approved and published!
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
