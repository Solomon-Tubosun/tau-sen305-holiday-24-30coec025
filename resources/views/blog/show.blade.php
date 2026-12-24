@extends('layouts.app')

@section('title', $post->title)

@section('content')
<div class="card shadow-sm">
    <div class="card-body p-4">
        <span class="badge bg-primary">{{ $post->category->name }}</span>

        <h1 class="mt-3">{{ $post->title }}</h1>

        <p class="text-muted">
            By {{ $post->user->name }} |
            {{ $post->published_at?->format('M d, Y') }}
        </p>

        <hr>

        <div style="white-space: pre-wrap;">{{ $post->body }}</div>
    </div>
</div>

<h4 class="mt-5">Comments ({{ $post->comments->count() }})</h4>

@auth
    <form action="{{ route('comments.store', $post) }}" method="POST" class="mb-4">
        @csrf
        <textarea name="body" class="form-control mb-2"
            placeholder="Write a comment..." required></textarea>
        <button class="btn btn-primary">Post Comment</button>
    </form>
@else
    <p><a href="{{ route('login') }}">Login</a> to comment.</p>
@endauth

@foreach($post->comments as $comment)
    <div class="border-bottom py-3">
        <strong>{{ $comment->user->name }}</strong>
        <p class="mb-1">{{ $comment->body }}</p>

        @if(auth()->check() && auth()->id() === $comment->user_id)
            <form action="{{ route('comments.destroy', $comment) }}" method="POST">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-outline-danger">Delete</button>
            </form>
        @endif
    </div>
@endforeach
@endsection