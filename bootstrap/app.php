<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');
        $middleware->append(\App\Http\Middleware\SecurityHeadersMiddleware::class);
        $middleware->append(\App\Http\Middleware\NegotiateMarkdownMiddleware::class);
        $middleware->redirectTo(
            guests: '/admin/login',
            users: '/admin'
        );
        $middleware->validateCsrfTokens(except: [
            'mail/inbound',
            'api/*',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $handle419 = function (Request $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Session expired. Please refresh the page and try again.',
                ], 419);
            }

            if ($request->hasSession()) {
                $request->session()->regenerateToken();
            }

            return redirect()
                ->back()
                ->withInput($request->except(['_token', 'verification_token']))
                ->withErrors([
                    'message' => 'Your session expired while the page was open. Please click "Verify you are human" and submit again.',
                ]);
        };

        $exceptions->render(function (TokenMismatchException $e, Request $request) use ($handle419) {
            return $handle419($request);
        });

        $exceptions->render(function (HttpExceptionInterface $e, Request $request) use ($handle419) {
            if ($e->getStatusCode() === 419) {
                return $handle419($request);
            }
        });
    })->create();
