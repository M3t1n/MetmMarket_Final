<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Kullanıcı giriş yapmış mı ve rolü 'admin' mi diye kontrol ediyoruz
        if (Auth::check() && Auth::user()->role === 'admin') {
            return $next($request); // Adminse geçişe izin ver
        }

        // Admin değilse ana sayfaya fırlat ve hata mesajı gönder
        return redirect()->route('dashboard')->with('error', 'Bu alana erişim yetkiniz yoktur kirwe!');
    }
}