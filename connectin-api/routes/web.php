<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::prefix('/blog')->name('blog.')->group(function() {

    Route::get('/', function (Request $request) {
        return [
            "link" => \route('blog.accueil', ['slug' => 'article', 'id' => 13]),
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
