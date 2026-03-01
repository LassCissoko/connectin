<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\{Comment, Post};

class CommentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $comments = Comment::with('user')->latest()->get();
        return response()->json($comments, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Post $post)
    {
        $validated = $request->validate([
        'content' => 'required|string|max:300',
      ]);

      $comment = $post->comments()->create([
        'content' => $validated['content'],
        'user_id' => Auth::id()
      ]);

      return response()->json($comment, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Comment $comment)
    {
        if (Auth::id() !== $comment->user_id) {
            return response()->json(["message" => "Modification non autorisé"], 403);
        }

        $validated = $request->validated([
        "content" => "required|string|max:300"
        ]);

        $comment->update($validated);
        return response()->json($comment, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Comment $comment)
    {
        if (Auth::id() != $comment->user_id) {
            return response()->json(["message" => "Supression non autorisé"], 403);
        }
        $comment->delete();
        return response()->json(["message" => "Le commentaire à bien était supprimé"], 200);
    }
}
