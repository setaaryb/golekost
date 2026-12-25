<?php

use App\Http\Middleware\AkunAktif;
use App\Http\Middleware\Peran;
use App\Http\Middleware\TolakDiblokir;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias(['role' => Peran::class, 'aktif' => AkunAktif::class]);
        $middleware->web(append: [TolakDiblokir::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
