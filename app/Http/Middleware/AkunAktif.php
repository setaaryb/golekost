<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AkunAktif
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->user()->status_akun !== 'aktif') {
            return back()->with('warning', 'Akun Anda belum aktif.');
        }

        return $next($request);
    }
}
