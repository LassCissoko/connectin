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
        return Post::with('user')->latest()->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
      $validated = $request->validate([
        'content' => 'required|string|max:300'
      ],[
        'content.required' => "Vous ne pouvez pas publié de post vide"
      ]);
      $post = Post::create([
        "content" => $validated["content"],
        "user_id" => Auth::id(),
      ]);

      $post->load('user');

    //   return response()->json($request, 201);
        return response()->json([
            'message' => "Poste publié !",
            'post' => $post], 200);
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

        $validated = $request->validate([
        "content" => "required|string|max:300"
        ]);

        $post->update($validated);
        // return response()->json($post, 200);
        return response()->json([
        'message' => 'Poste modifié !',
        'post' => $validated
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
      if (!$post || $post->user_id !== Auth::id()) {
        return response()->json(['message' => "Action non autorisé"], 403);
    }
     $post->delete();
     return response()->json([
     'message' => "Le poste à bien était supprimé",
     'post' => $post], 200);
    }
}