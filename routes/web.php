<?php

use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
})->name('home');


Route::get('/', fn() => redirect('/posts'));

Route::get('/posts', \App\Livewire\Posts\Index::class)->name('posts.index');
