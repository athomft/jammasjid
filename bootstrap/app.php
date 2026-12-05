<?php

use App\Http\Middleware\AuthenticateUser;
use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Middleware\MarkReloadOnWrite;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $trustedProxies = array_values(array_filter(array_map('trim', explode(',', (string) env('TRUSTED_PROXIES', '')))));
        $middleware->trustProxies(at: $trustedProxies);
        $middleware->alias([
            'admin' => AuthenticateUser::class,
            'admin.role' => EnsureUserIsAdmin::class,
            'reload.on-write' => MarkReloadOnWrite::class,
        ]);
        $middleware->validateCsrfTokens(except: [
            'api/*',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );

        $exceptions->renderable(function (NotFoundHttpException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json(['error' => 'Not Found'], 404);
            }

            return response()->view('errors.404', [], 404);
        });

        $exceptions->renderable(function (Throwable $e, Request $request) {
            if ($request->is('api/*')) {
                error_log('API_EXCEPTION: '.$e->getMessage().' in '.$e->getFile().':'.$e->getLine());

                return response()->json(['error' => 'Server Error'], 500);
            }
            if (app()->environment('production')) {
                return response()->view('errors.500', [], 500);
            }
        });
    })->create();
