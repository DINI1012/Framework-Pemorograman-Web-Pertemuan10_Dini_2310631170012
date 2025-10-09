<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // <-- PENTING: Import Auth Facade
use Symfony\Component\HttpFoundation\Response;

class RoleCheck
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string ...$roles  // <-- PENTING: Menerima parameter role
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Jika user tidak login, langsung lempar ke halaman login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Loop melalui setiap role yang diizinkan yang dikirim dari route
        foreach ($roles as $role) {
            // Cek apakah role user yang sedang login cocok dengan salah satu role yang diizinkan
            if (Auth::user()->role == $role) {
                // Jika cocok, izinkan request untuk melanjutkan
                return $next($request);
            }
        }

        // Jika setelah dicek semua tidak ada role yang cocok, logout dan redirect
        // Anda bisa juga tidak me-logout, cukup redirect saja.
        // Auth::logout(); 
        
        // Redirect ke halaman sebelumnya dengan pesan error
        return back()->with('error', 'You are not authorized to access this page.');
    }
}