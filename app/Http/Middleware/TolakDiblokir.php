<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TolakDiblokir
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->user()?->status_akun === 'diblokir') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('beranda')->with('error', 'Akun Anda diblokir.');
        }

        return $next($request);
    }
}
