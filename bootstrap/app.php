<?php

use App\Exceptions\Handler as AppExceptionHandler;
use App\Http\Middleware\EnsureEmailIsNotVerified;
use App\Http\Middleware\EnsureUserIsAdmin;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;
use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withEvents(discover: true)
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->throttleApi('api');
        $middleware->redirectGuestsTo(
            fn (Request $request) => $request->expectsJson() ? null : route('auth.login.view'),
        );
        $middleware->redirectUsersTo(
            function (Request $request) {
                /**
                 * @var \App\Models\User|null
                 */
                $user = $request->user();
                
                return redirect($user?->getHomePath() ?? '/');
            },
        );
        $middleware->alias([
            'isAdmin' => EnsureUserIsAdmin::class,
            'notVerified' => EnsureEmailIsNotVerified::class,
            'role' => RoleMiddleware::class,
            'permission' => PermissionMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })
    ->withSingletons([
        ExceptionHandler::class => AppExceptionHandler::class,
    ])
    ->create();
