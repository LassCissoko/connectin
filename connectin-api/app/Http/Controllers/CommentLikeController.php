<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Comment;
use App\Models\User;

class CommentLikeController extends Controller
{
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