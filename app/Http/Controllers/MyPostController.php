<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MyPostController extends Controller
{
    public function index()
    {
        $posts = auth()->user()->posts()->latest()->paginate(10);

        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        $categories = Category::all();

        return view('posts.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'status' => 'required|in:draft,published',
        ]);

        $validated['slug'] = Str::slug($validated['title']) . '-' . Str::random(6);
        $validated['published_at'] = $validated['status'] === 'published' ? now() : null;

        auth()->user()->posts()->create($validated);

        return redirect()->route('my-posts.index')
            ->with('success', 'Post created successfully.');
    }

    public function edit(Post $post)
    {
        abort_unless($post->user_id === auth()->id(), 403);

        $categories = Category::all();

        return view('posts.edit', compact('post', 'categories'));
    }

    public function update(Request $request, Post $post)
    {
        abort_unless($post->user_id === auth()->id(), 403);

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'status' => 'required|in:draft,published',
        ]);

        if ($validated['status'] === 'published') {
            $validated['published_at'] = $post->published_at ?? now();
        } else {
            $validated['published_at'] = null;
        }

        $post->update($validated);

        return redirect()->route('my-posts.index')
            ->with('success', 'Post updated successfully.');
    }

    public function destroy(Post $post)
    {
        abort_unless($post->user_id === auth()->id(), 403);

        $post->delete();

        return back()->with('success', 'Post deleted successfully.');
    }

    public function comment(Request $request, Post $post)
    {
        abort_unless($post->status === 'published', 404);

        $validated = $request->validate([
            'body' => 'required|string|max:2000',
        ]);

        $post->comments()->create([
            'user_id' => auth()->id(),
            'body' => $validated['body'],
        ]);

        return back()->with('success', 'Comment added.');
    }

    public function deleteComment(\App\Models\Comment $comment)
    {
        abort_unless($comment->user_id === auth()->id(), 403);

        $comment->delete();

        return back()->with('success', 'Comment deleted.');
    }
}