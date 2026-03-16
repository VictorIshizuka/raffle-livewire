<?php

use App\Livewire\Auth\Login;
use App\Livewire\RaffleApplication;
use Illuminate\Support\Facades\Route;

Route::get('/login', Login::class)->middleware('guest')->name('login');

Route::middleware('auth')->group(function () {
    Route::get('/', RaffleApplication::class)->name('home');
});
