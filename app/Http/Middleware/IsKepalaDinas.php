<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class IsKepalaDinas
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->role === 'kepala_dinas') {
            return $next($request);
        }
        
        abort(403, 'Akses Ditolak. Khusus Kepala Dinas.');
    }
}