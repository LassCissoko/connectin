<?php

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;


Route::prefix('/blog')->name('blog.')->group(function() {

    Route::get('/', function () {

        $data = [
            'firstname' => 'yazid',
            'slug' => 'user'
        ];

        return [
            "link" => \route('blog.accueil', ['slug' => 'article', 'id' => 13]),
            "user" => $data
        ];
    });
    
    Route::get('/{slug}-{id}', function(string $slug, string $id, Request $request) {
        return [
            "slug" => $slug,
            'id' => $id,
            "name" => $request->input('name'),
        ];
    })-> where([
        'id' => '[0-9]+',
        'slug' => '[a-z0-9\-]+'
    ])->name('accueil');
});

Route::get('/setup-user', function () {
    DB::table('users')->insert([
        'firstname' => 'aaa',
        'lastname'  => 'bbb',
        'email'     => 'aaa@gmail.com',
        'password'  => password_hash('mon_pass', PASSWORD_BCRYPT),
    ]);

    return "Nouvel utilisateur créé";
});
