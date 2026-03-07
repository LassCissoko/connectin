<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Comment;


class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'users';
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'id',
        'firstname',
        'lastname',
        'email',
        'password',
        'created_at',
        'updated_at'
    ];


    public function posts() {
        return $this->hasMany(Post::class,'user_id', 'id');
    }

    public function postLikes() {
        return $this->hasMany(PostLike::class,'user_id', 'id');
    }

    public function comments() {
        return $this->hasMany(Comment::class,'user_id', 'id');
    }
    public function commentLikes() {
        return $this->hasMany(CommentLike::class,'user_id', 'id');
    }

    public function User()
    {
        return $this->belongsTo(User::class, 'user_id')->withDefault([
            'firstname' => 'Utilisateur',
            'lastname' => 'Supprimé'
        ]);
    }
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function deleteAccount($keepContent = false)
    {
    // On garde les postes et commentaires mais n'affiche pas le nom de l'utilisateur
        if($keepContent) {
            $this->posts()->update(['user_id' => null]);
            $this->comments()->update(['user_id' => null]);
        } else {
            $this->post()->delete();
            $this->comments()->delete();
        }
    // Supressions des likes sur les postes & commentaires
        $this->PostLike()->delete();
        $this->commentsLikes()->delete();

        return $this->delete();
    }
}
