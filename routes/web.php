<?php

use App\Http\Controllers\authentication;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\usermiddleware;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return view('home');
})->middleware(usermiddleware::class);


// Public routes (without middleware)

Route::get('/signup', [authentication::class, 'showSignupForm']);
Route::get('/login', [authentication::class, 'showLoginForm']);
Route::post('/signup', [authentication::class, 'signup']);
Route::post('/login', [authentication::class, 'login']);

// Protected routes (middleware applied successfully)

Route::middleware(usermiddleware::class)->group(function () {

    
    Route::post('/userForm',  [authentication::class, 'userForm']);
    Route::get('/userForm',  [authentication::class, 'viewUserForm']);
    Route::get('/viewFormData', [authentication::class, 'viewFormData']);
    Route::get('/search', [authentication::class, 'viewFormData']);
    Route::get('/logout', [authentication::class, 'logout']);
    Route::get('/delete/{id}', [authentication::class, 'delete']);
    Route::get('/edit/{id?}', [authentication::class, 'edit']);
    // Route::get('/update/{id?}', [authentication::class, 'update']);

});
