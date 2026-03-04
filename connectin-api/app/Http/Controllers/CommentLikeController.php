<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Comment;
use App\Models\User;

class CommentLikeController extends Controller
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
    // public function store(Comment $comment, Request $request)
    // {
    //     $comment->likes()->updateOrCreate([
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
    // public function destroy(Comment $comment, Request $request)
    // {
    //     $comment->likes()->where('user_id', $request->user()->id)->delete();

    //     return back();
    // }

    public function toggle(Comment $comment)
    {
        $user = Auth::id();

        $like = $comment->likes()->where("user_id", $user)->first();

        if ($like) {
            $like->delete();
            return response()->json(['message' => "Vous n'aimez plus le commentaire", 'liked' => false]);
        }
        $comment->likes()->create([
            'user_id' => $user
        ]);

        return response()->json(['message' => 'Vous aimez le commentaire !', 'liked' => true], 201);
    }
}