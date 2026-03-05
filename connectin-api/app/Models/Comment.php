<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\CommentLike;
use App\Models\Post;

class Comment extends Model
{
    protected $table = 'comments';

    protected $fillable = [
        'id',
        'user_id',
        'post_id',
        'content',
        'created_at',
        'updated_at'
    ];

     public function User() {
        // return  $this->belongsTo(User::class, 'user_id' , 'id');

        return $this->belongsTo(User::class, 'user_id')->withDefault([
            'firstname' => 'Utilisateur',
            'lastname' => 'Supprimé'
        ]);
    }
    
     public function Post() {
        return $this->belongsTo(Post::class, 'post_id' , 'id');
    }

    public function likes() {
        return $this->hasMany(CommentLike::class);
    }
}
