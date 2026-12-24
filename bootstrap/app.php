<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias(['role' => \App\Http\Middleware\Role::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Bentuk error API dibuat sama dengan jawaban berhasil.
        $exceptions->respond(function (Response $response, Throwable $e, Request $request) {
            if (! $request->is('api/*')) {
                return $response;
            }

            $status = $response->getStatusCode();

            return response()->json(array_filter([
                'success' => false,
                'message' => match ($status) {
                    404 => 'Data tidak ditemukan.',
                    405 => 'Metode ini tidak didukung.',
                    422 => 'Data yang dikirim tidak valid.',
                    429 => 'Terlalu banyak permintaan. Coba lagi sebentar.',
                    default => 'Terjadi kesalahan di server.',
                },
                'errors' => $e instanceof ValidationException ? $e->errors() : null,
            ], fn ($nilai) => $nilai !== null), $status, $status === 422 ? [] : $response->headers->all());
        });
    })->create();
