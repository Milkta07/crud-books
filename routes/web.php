<?php

use App\Livewire\Books\Create;
use App\Livewire\Books\Index;
use App\Livewire\Books\Update;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('books', Index::class) ->name('books.index');
Route::get('books/create', Create::class) ->name('books.create');
Route::get('books/{book}/edit', Update::class) ->name('books.edit');

require __DIR__.'/settings.php';
