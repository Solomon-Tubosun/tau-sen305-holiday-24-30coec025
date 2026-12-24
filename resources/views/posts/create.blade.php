@extends('layouts.app')

@section('title', 'Create Post')

@section('content')
<h2>Create Post</h2>

<form action="{{ route('my-posts.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Title</label>
        <input name="title" class="form-control" value="{{ old('title') }}" required>
    </div>

    <div class="mb-3">
        <label>Category</label>
        <select name="category_id" class="form-select" required>
            @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Content</label>
        <textarea name="body" rows="8" class="form-control" required>{{ old('body') }}</textarea>
    </div>

    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-select">
            <option value="draft">Draft</option>
            <option value="published">Published</option>
        </select>
    </div>

    <button class="btn btn-primary">Create Post</button>
</form>
@endsection