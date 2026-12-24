@extends('layouts.app')

@section('title', 'My Posts')

@section('content')
<div class="d-flex justify-content-between mb-4">
    <h2>My Posts</h2>
    <a href="{{ route('my-posts.create') }}" class="btn btn-primary">New Post</a>
</div>

@forelse($posts as $post)
    <div class="card mb-3">
        <div class="card-body">
            <h5>{{ $post->title }}</h5>
            <span class="badge bg-secondary">{{ $post->status }}</span>

            <a href="{{ route('my-posts.edit', $post) }}" class="btn btn-sm btn-outline-primary">Edit</a>

            <form action="{{ route('my-posts.destroy', $post) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-outline-danger"
                    onclick="return confirm('Delete this post?')">Delete</button>
            </form>
        </div>
    </div>
@empty
    <p>You haven't created any posts yet.</p>
@endforelse

{{ $posts->links() }}
@endsection