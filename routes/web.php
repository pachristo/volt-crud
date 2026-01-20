<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return view('welcome');
})->name('home');


Route::get('/', fn() => redirect('/posts'));

Route::view('/posts', 'livewire.posts.index')
    ->name('posts.index');