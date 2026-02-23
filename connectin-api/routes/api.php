<?php

// use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Request;

Route::get('/user', function (Request $request) {
    
})->middleware('auth:sanctum');

// Route::get("/ping", function () {
//     return response()->json(["status" => "ok", "message" => "API fonctionnelle"]);
// });

