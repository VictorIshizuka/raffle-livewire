<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LogoutController extends Controller
{
    public function __invoke():RedirectResponse
    {
        auth()->logout();
        session()->invalidate();
        session()->regenerateToken();

        return to_route('home');
    }
}
