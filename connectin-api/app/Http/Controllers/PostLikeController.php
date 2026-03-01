<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Post;

class PostLikeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    // public function store(Request $request, Post $post)
    // {
    //     $post->likes()->updateOrCreate([
    //         'user_id' => $request->user()->id
    //     ]);
    //     return back();
    // }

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
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    // public function destroy(Post $post, Request $request)
    // {
    //     $post->likes()->where('user_id', $request->user()->id)->delete();

    //     return back();
    // }

    public function toggle(Post  $post)
    {
        $user = Auth::id();

        $like = $post->likes()->where('user_id', $user)->first();

        if ($like) {
            $like->delete();
            return response()->json(['message' => 'Like supprimé', 'liked' => false]);
        }
        $post->likes()->create([
            'user_id' => $user
        ]);

        return response()->json(['message' => 'Poste liké !', 'liked' => true], 201);
        }
}
