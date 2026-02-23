<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
}
