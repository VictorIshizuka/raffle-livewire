<?php

use App\Http\Controllers\Auth\LogoutController;
use App\Livewire\Page\Auth\Login;
use App\Livewire\Page\Admin\Raffle;
use App\Livewire\RaffleApplication;
use Illuminate\Support\Facades\Route;

Route::get('/login', Login::class)->middleware('guest')->name('login');

Route::get('/', RaffleApplication::class)->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/admin/raffle', Raffle::class)->middleware('can:admin')->name('admin.raffle');

    Route::get('/logout', LogoutController::class)->name('logout');
});
