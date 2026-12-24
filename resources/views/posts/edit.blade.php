@extends('layouts.app')

@section('title', 'Edit Post')

@section('content')
<h2>Edit Post</h2>

<form action="{{ route('my-posts.update', $post) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Title</label>
        <input name="title" class="form-control" value="{{ old('title', $post->title) }}" required>
    </div>

    <div class="mb-3">
        <label>Category</label>
        <select name="category_id" class="form-select" required>
            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    @selected(old('category_id', $post->category_id) == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Content</label>
        <textarea name="body" rows="8" class="form-control" required>{{ old('body', $post->body) }}</textarea>
    </div>

    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-select">
            <option value="draft" @selected($post->status === 'draft')>Draft</option>
            <option value="published" @selected($post->status === 'published')>Published</option>
        </select>
    </div>

    <button class="btn btn-primary">Save Changes</button>
</form>
@endsection