<?php

use App\Http\Middleware\CaptureLeadSource;
use App\Http\Middleware\HandleInertiaRequests;
use App\Http\Middleware\HandleRedirects;
use App\Http\Middleware\ShowComingSoon;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Redirects from Filament > SEO > Redirects. Global (not in the web group):
        // old URLs have no route, and route middleware never runs for a 404
        $middleware->prepend(HandleRedirects::class);

        $middleware->web(append: [
            CaptureLeadSource::class,
            HandleInertiaRequests::class,
            // "Coming soon" page while maintenance is on (after Inertia shares its props)
            ShowComingSoon::class,
        ]);

        $middleware->redirectGuestsTo('/login');
        $middleware->redirectUsersTo('/account');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->respond(function (Response $response, Throwable $exception, Request $request) {
            $status = $response->getStatusCode();

            // The admin panel (Filament/Livewire) keeps Laravel's own responses
            if ($request->is('admin*', 'livewire*')) {
                return $response;
            }

            // Expired session or CSRF token: go back with a message
            if ($status === 419) {
                return back()->with('status', 'The page expired, please try again.');
            }

            // Branded error page outside local development (locally the debug page stays)
            if (! app()->environment(['local', 'testing']) && in_array($status, [403, 404, 500, 503], true)) {
                // A 404 matches no route, so the web middleware never ran: share the site props
                // (brand, contact, social, SEO defaults) here, or the header and footer render empty
                $inertia = app(HandleInertiaRequests::class);
                Inertia::version(fn () => $inertia->version($request));
                Inertia::share($inertia->share($request));

                return Inertia::render('Error', ['status' => $status])
                    ->toResponse($request)
                    ->setStatusCode($status);
            }

            return $response;
        });
    })->create();
