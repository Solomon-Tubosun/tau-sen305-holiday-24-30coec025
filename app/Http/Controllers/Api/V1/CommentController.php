<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\CommentResource;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Post $post)
    {
        abort_unless($post->status === 'published', 404);

        $validated = $request->validate([
            'body' => 'required|string|max:2000',
        ]);

        $comment = $post->comments()->create([
            'user_id' => auth('api')->id(),
            'body' => $validated['body'],
        ]);

        return (new CommentResource(
            $comment->load('user')
        ))->response()->setStatusCode(201);
    }

    public function destroy(Comment $comment)
    {
        abort_unless($comment->user_id === auth('api')->id(), 403);

        $comment->delete();

        return response()->json([
            'message' => 'Comment deleted successfully'
        ]);
    }
}