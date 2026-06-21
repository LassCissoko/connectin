<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\{Comment, Post};

class CommentController extends Controller
{
    public function byPost(Post $post)
    {
        $comments = $post->comments()
            ->with('user')
            ->withCount('likes')
            ->latest()
            ->get();

        $userId = Auth::id();
        $comments->transform(function ($comment) use ($userId) {
            $comment->user_liked = $comment->likes()->where('user_id', $userId)->exists();
            return $comment;
        });

        return response()->json($comments);
    }

    public function store(Request $request, Post $post)
    {
        $validated = $request->validate([
            'content' => 'required|string|max:500',
        ], [
            'content.required' => 'Le commentaire ne peut pas être vide.',
        ]);

        $comment = $post->comments()->create([
            'content' => $validated['content'],
            'user_id' => Auth::id(),
        ]);

        $comment->load('user');
        $comment->loadCount('likes');
        $comment->user_liked = false;

        return response()->json($comment, 201);
    }

    public function update(Request $request, Comment $comment)
    {
        if ($comment->user_id !== Auth::id()) {
            return response()->json(['message' => 'Action non autorisée'], 403);
        }

        $validated = $request->validate([
            'content' => 'required|string|max:500',
        ]);

        $comment->update($validated);

        return response()->json(['message' => 'Commentaire modifié !', 'comment' => $comment]);
    }

    public function destroy(Comment $comment)
    {
        if ($comment->user_id !== Auth::id()) {
            return response()->json(['message' => 'Action non autorisée'], 403);
        }

        $comment->delete();

        return response()->json(['message' => 'Commentaire supprimé.']);
    }
}
