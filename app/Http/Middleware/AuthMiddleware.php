<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class AuthMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Debugging: Cek session & auth
        \Log::info('Auth Status:', ['auth' => Auth::check(), 'session_user' => Session::get('user')]);

        // Cek apakah user login dengan internal Auth Laravel
        if (Auth::check()) {
            return $next($request);
        }

        // Cek apakah user login dengan API eksternal (pakai session)
        if (Session::has('user') && Session::get('user.token')) {
            return $next($request);
        }

        // Jika tidak ada yang login, redirect ke login
        return redirect('/login')->with('error', 'Silakan login terlebih dahulu.');
    }
}