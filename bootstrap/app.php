<?php

use App\Http\Middleware\HeaderKeamanan;
use App\Support\ValidasiFoto;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\PostTooLargeException;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(HeaderKeamanan::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Body melebihi post_max_size PHP: tetap balas dengan format galat /api/predict
        $exceptions->render(function (PostTooLargeException $e, Request $request) {
            if ($request->is('api/predict')) {
                return response()->json(['error' => ValidasiFoto::PESAN_UKURAN, 'kode' => 'UKURAN_FOTO'], 413);
            }
        });
    })->create();
