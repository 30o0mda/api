<?php

use App\Events\VerifyEmail;
use App\Http\Middleware\ApiLang;
use App\Listeners\TestListener;
use App\Listeners\VerifyEmailByCodeFired;
use App\Listeners\VerifyEmailFired;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(\App\Http\Middleware\ApiLang::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->withEvents([

        [VerifyEmail::class,        VerifyEmailFired::class],
        VerifyEmailFired::class ,
        TestListener::class

    ])
    ->create();
