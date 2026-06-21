<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class PostLike extends Model
{
    protected $table = 'post_likes';

    protected $fillable = [
        'id',
        'user_id',
        'post_id',
        'status',
        'created_at',
        'updated_at'
    ];

    public function user() {
        return $this->belongsTo(User::class, 'user_id' , 'id');
    }

    public function post() {
        return $this->belongsTo(Post::class, 'post_id', 'id');
    }

    // public function store(Request $request, Post $post)
    // {
    //     $post->isLikedBy($request->user());
    // }
    
    public function likes() {
        return $this->hasMany(PostLike::class);
    }
}

