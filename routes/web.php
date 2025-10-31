<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\BlogController;
use Illuminate\Support\Facades\Route;
// use Illuminate\Support\Facades\Session;

Route::get('/', function () {
    // return view('welcome');
    echo "Welcome to the Home Page!";
});

Route::get('/registration', function () {
    return view('registration');
});

// Route::post('/submit-registration', [UserController::class, 'submitRegistration'])->name('submit.registration');

// Route::get('/login', function () {
//     return view('login');
// })->name('login');

// Route::post('/login', [UserController::class, 'login'])->name('login_form');

// Route::get('/logout', [UserController::class, 'logout'])->name('logout');

// Route::get('/dashboard', [BlogController::class, 'index'])->name('dashboard');

// Route::get('/edit_blog/{id}', [BlogController::class, 'edit'])->name('edit.blog');
// Route::post('/update_blog/{id}', [BlogController::class, 'update'])->name('update.blog');

// Route::get('/blogs/create', [BlogController::class, 'create'])->name('blogs.create');
// Route::post('/blogs', [BlogController::class, 'store'])->name('blogs.store');
// Route::get('/blogs/{id}/edit', [BlogController::class, 'edit'])->name('blogs.edit');
// Route::post('/blogs/{id}', [BlogController::class, 'update'])->name('blogs.update');
// Route::post('/blogs/{id}/delete', [BlogController::class, 'destroy'])->name('blogs.destroy');


