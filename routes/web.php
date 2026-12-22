<?php

use App\Models\Post;
use Illuminate\Support\Facades\Route;

//Route::view('/', 'welcome')->name('home');
Route::get('/', function(){
    $posts=Post::with('categoria', 'user')
        ->where('estado', 'Publicado')
        ->orderBy('id', 'desc')
        ->get();
    return view('welcome', compact('posts'));
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    //Route::view('dashboard', 'dashboard')->name('dashboard');
    Route::livewire('posts', 'posts.⚡show-user-posts')->name('dashboard');

});

require __DIR__.'/settings.php';
