<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\BlogController;

Route::get('/', function () {
    return redirect('/login');
});

Auth::routes();

Route::middleware('auth')->group(function () {
    Route::get('/home', [BlogController::class, 'dashboard'])->name('home');
     Route::get('/blogs/trashed', [BlogController::class, 'trashed'])->name('blogs.trashed');
    Route::post('/blogs/{id}/restore', [BlogController::class, 'restore'])->name('blogs.restore');
    Route::delete('/blogs/{id}/force-delete', [BlogController::class, 'forceDelete'])->name('blogs.forceDelete');
    Route::resource('blogs', BlogController::class);
});