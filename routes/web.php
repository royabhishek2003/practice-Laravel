<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return "Hello World!";
});

Route::view('/home', 'welcome');

// Route::get('/user/{id}/{name?}', function ($id, $name=null) {
//     return "User ID: " . $id . ", Name: " . $name;
// });


// Route::get('/user/{id}/{name?}', function ($id, $name=null) {
//     return view('hello',['id'=>$id , 'name'=>$name]);
// });

// Temporary Redirection 

Route::redirect('/welcome', '/home', 301);

// using Controller 

use App\Http\Controllers\Usercontoller;
// syntex
Route::get('/user/{id}/{name?}', [Usercontoller::class, 'index']);




