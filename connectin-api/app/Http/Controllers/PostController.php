<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::with('user')->latest()->get();
        return response()->json($posts, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
      $validated = $request->validate([
        'content' => 'required|string|max:300'
      ]);
      Post::create([
        "content" => $validated["content"],
        "user" => Auth::id()
      ]);
      return response()->json($request, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        return response()->json($post, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        if (Auth::id() !== $post->user_id) {
            return response()->json(["message" => "Modification non autorisé"], 403);
        }

        $validated = $request->validate([
        "content" => "required|string|max:300"
        ]);

        $post->update($validated);
        return response()->json($post, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Post $post)
    {
        if (Auth::id() !== $post->user_id) {
        return response()->json(['message' => 'Supression non autoisé'], 403);
    }
     $post->delete();
     return response()->json(['message' => "Le poste à bien était supprimé"], 200);
    }
}