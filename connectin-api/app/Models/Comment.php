<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\CommentLike;

class Comment extends Model
{
    protected $table = 'comment';

    protected $fillable = [
        'id',
        'user_id',
        'post_id',
        'content',
        'created_at',
        'updated_at'
    ];

     public function User() {
        return $this->belongsTo(User::class, 'user_id' , 'id');
    }

     public function Post() {
        return $this->belongsTo(Post::class, 'post_id' , 'id');
    }

    public function likes() {
        return $this->hasMany(CommentLike::class);
    }
}
