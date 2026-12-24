@extends('layouts.app')

@section('title', 'Home - Student Blog')

@section('content')
<div class="p-5 mb-4 bg-dark text-white rounded-3">
    <h1>Welcome to Student Blog</h1>
    <p>Discover ideas, share knowledge and join the conversation.</p>
</div>

<form method="GET" action="/" class="row g-2 mb-4">
    <div class="col-md-6">
        <input type="text" name="search" class="form-control"
            placeholder="Search articles..." value="{{ request('search') }}">
    </div>

    <div class="col-md-4">
        <select name="category" class="form-select">
            <option value="">All Categories</option>
            @foreach($categories as $category)
                <option value="{{ $category->slug }}"
                    @selected(request('category') == $category->slug)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-2">
        <button class="btn btn-primary w-100">Search</button>
    </div>
</form>

<div class="row">
    @forelse($posts as $post)
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <span class="badge bg-primary">{{ $post->category->name }}</span>
                    <h5 class="mt-3">{{ $post->title }}</h5>
                    <p class="text-muted">
                        By {{ $post->user->name }}
                    </p>
                    <p>{{ Str::limit($post->body, 120) }}</p>
                    <a href="{{ route('posts.show', $post) }}"
                        class="btn btn-outline-primary btn-sm">
                        Read More
                    </a>
                </div>
            </div>
        </div>
    @empty
        <p>No published posts found.</p>
    @endforelse
</div>

{{ $posts->links() }}
@endsection