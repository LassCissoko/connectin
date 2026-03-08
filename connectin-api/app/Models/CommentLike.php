<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommentLike extends Model
{
    protected $table = 'comment_likes';

    protected $fillable = [
        'id',
        'user_id',
        'comment_id'
    ];

     public function Comment() {
        return $this->belongsTo(Comment::class,'comment_id', 'id');
    }

    public function User() {
        return $this->belongsTo(User::class,'user_id', 'id');
    }
}
