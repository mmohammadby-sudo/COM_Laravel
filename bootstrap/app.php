<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Event;
use App\Events\ProductCreated;
use App\Listeners\LogProductCreated;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
       
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Route middleware
      


        $middleware->alias([
            'permission' => \App\Http\Middleware\CheckPermission::class,
            'setLocale' => \App\Http\Middleware\SetLang::class,

        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

Event::listen(ProductCreated::class, [LogProductCreated::class, 'handle']);

