<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->web(append: [
            \App\Http\Middleware\ApplyLocaleAndCurrency::class,
        ]);
        $middleware->validateCsrfTokens(except: [
            'payment/3d/response',
            'payment/3d/response*',
        ]);
        $middleware->api(remove: [
            \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
            \Illuminate\Cookie\Middleware\EncryptCookies::class,
            \Illuminate\Session\Middleware\StartSession::class,
        ]);
        $middleware->alias([
            'admin' => \App\Http\Middleware\Auth\CheckIsAdmin::class,
            'check_user_type' => \App\Http\Middleware\Auth\CheckUserType::class,
            'ensure_agency_setup' => \App\Http\Middleware\Auth\EnsureAgencySetup::class,
            'ensure_agency_approved' => \App\Http\Middleware\Auth\EnsureAgencyApproved::class,
            'ensure_provider_setup' => \App\Http\Middleware\Auth\EnsureProviderSetup::class,
            'ensure_provider_approved' => \App\Http\Middleware\Auth\EnsureProviderApproved::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
