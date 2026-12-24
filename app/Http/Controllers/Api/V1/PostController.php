<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $posts = Post::with(['user', 'category'])
            ->where('status', 'published')
            ->when($request->category, function ($query, $category) {
                $query->whereHas('category', function ($q) use ($category) {
                    $q->where('slug', $category);
                });
            })
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('body', 'like', "%{$search}%");
                });
            })
            ->latest('published_at')
            ->paginate(10);

        return PostResource::collection($posts);
    }

    public function show(Post $post)
    {
        abort_unless($post->status === 'published', 404);

        return new PostResource(
            $post->load(['user', 'category', 'comments.user'])
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'status' => ['required', Rule::in(['draft', 'published'])],
        ]);

        $validated['user_id'] = auth('api')->id();
        $validated['slug'] = Str::slug($validated['title']) . '-' . Str::random(6);
        $validated['published_at'] = $validated['status'] === 'published'
            ? now()
            : null;

        $post = Post::create($validated);

        return (new PostResource(
            $post->load(['user', 'category'])
        ))->response()->setStatusCode(201);
    }

    public function update(Request $request, Post $post)
    {
        abort_unless($post->user_id === auth('api')->id(), 403);

        $validated = $request->validate([
            'category_id' => 'sometimes|required|exists:categories,id',
            'title' => 'sometimes|required|string|max:255',
            'body' => 'sometimes|required|string',
            'status' => ['sometimes', 'required', Rule::in(['draft', 'published'])],
        ]);

        if (isset($validated['title'])) {
            $validated['slug'] = Str::slug($validated['title']) . '-' . Str::random(6);
        }

        if (isset($validated['status'])) {
            $validated['published_at'] = $validated['status'] === 'published'
                ? ($post->published_at ?? now())
                : null;
        }

        $post->update($validated);

        return new PostResource($post->load(['user', 'category']));
    }

    public function destroy(Post $post)
    {
        abort_unless($post->user_id === auth('api')->id(), 403);

        $post->delete();

        return response()->json([
            'message' => 'Post deleted successfully'
        ]);
    }
}