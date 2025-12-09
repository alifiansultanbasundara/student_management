<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        if (Auth::user()->role !== 'admin') {
            if (Auth::user()->role === 'mahasiswa') {
                return redirect('/mahasiswa/dashboard')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
            } elseif (Auth::user()->role === 'user') {
                return redirect('/user/dashboard')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
            } else {
                return redirect('/login')->with('error', 'Role tidak valid.');
            }
        }

        return $next($request);
    }
}
