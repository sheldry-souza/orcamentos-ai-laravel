<?php

use Illuminate\Support\Facades\Route;

use App\Livewire\Quotes\Create;
use App\Livewire\Quotes\Show;

Route::get('/quotes/new', Create::class)->name('quotes.new');
Route::get('/quotes/{quote}', Show::class)->name('quotes.show');
