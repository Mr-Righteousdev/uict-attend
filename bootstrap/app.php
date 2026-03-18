<?php

use App\Http\Middleware\EnsureUserIsActive;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Exceptions\UnauthorizedException;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
        $middleware->append(EnsureUserIsActive::class);
        $middleware->alias([
            'role' => RoleMiddleware::class,
            'permission' => PermissionMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (
            UnauthorizedException $e,
            Request $request
        ) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthorized.'], 403);
            }

            // Redirect to their correct dashboard instead of 403
            if (Auth::check()) {
                $user = Auth::user();
                if ($user->hasRole(['super_admin', 'registrar'])) {
                    return redirect()->route('admin.dashboard')
                        ->with('error', 'You do not have access to that page.');
                }
                if ($user->hasRole('coordinator')) {
                    return redirect()->route('coordinator.dashboard')
                        ->with('error', 'You do not have access to that page.');
                }
            }

            return redirect()->route('login');
        });
    })->create();
