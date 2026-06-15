<?php

use App\Http\Middleware\ApplyCompanySettings;
use App\Http\Middleware\EnsureStoreSelected;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\RestrictDevRoutes;
use App\Http\Middleware\SetLocale;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            // Developer / maintenance routes (/migrate, /seed, /clear-cache,
            // /phpinfo…). Loaded ONLY when POS_DEV_ROUTES=true, so normally
            // they are never registered — there is no 404-guarded closure to
            // probe, and no anonymous path to migrate:fresh. See config/pos.php 'dev'.
            if (config('pos.dev.routes_enabled', false)) {
                Route::middleware('web')->group(base_path('routes/dev.php'));
            }
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'store.selected' => EnsureStoreSelected::class,
            'set.locale'     => SetLocale::class,
            'dev.route'      => RestrictDevRoutes::class,
        ]);

        // Apply company-configured settings (name → config('app.name'), …)
        // to every web request so views, mailers, and exceptions see them.
        $middleware->web(prepend: [ApplyCompanySettings::class]);

        // Deactivating a user must take effect immediately, not whenever their
        // session happens to expire. No-op for guests.
        $middleware->web(append: [EnsureUserIsActive::class]);

        // Payment gateway webhook routes — Stripe (and future providers)
        // sign the payload at their own signing-secret HMAC, so they
        // can't carry a Laravel CSRF token. The signature verifier in
        // the controller is the auth.
        $middleware->validateCsrfTokens(except: [
            'webhooks/stripe',
            'webhooks/razorpay',
            'webhooks/paystack',
            'webhooks/flutterwave',
            'webhooks/mercado_pago',
            'webhooks/commerce/*',
            'webhooks/whatsapp/*',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {

        // Provider secrets are nested form fields; Laravel's default list only
        // excludes top-level password fields. Never persist these in session
        // flash data after a validation redirect.
        $exceptions->dontFlash([
            'credentials.consumer_secret',
            'credentials.client_secret',
            'credentials.webhook_secret',
            'header_scripts',
            'footer_scripts',
        ]);

        // A permission failure (policy `authorize()` or `abort(403)`) on a
        // normal browser navigation should feel friendly: bounce the user
        // back to the dashboard with a toast rather than dumping the bare
        // "403 · This action is unauthorized" screen. AJAX/API callers still
        // get the raw 403 JSON so the axios layer can react to it.
        $exceptions->render(function (\Throwable $e, \Illuminate\Http\Request $request) {
            $is403 = $e instanceof \Illuminate\Auth\Access\AuthorizationException
                || ($e instanceof \Symfony\Component\HttpKernel\Exception\HttpExceptionInterface
                    && $e->getStatusCode() === 403);

            // Only reshape real browser PAGE navigations (GET) for signed-in
            // users. JSON/AJAX callers, forbidden form actions (POST/PATCH/
            // DELETE — usually AJAX anyway), and guests fall through to the
            // defaults (guests get the login redirect from the auth layer).
            if (! $is403
                || ! $request->isMethod('GET')
                || $request->expectsJson()
                || ! $request->user()) {
                return null;
            }

            return redirect()
                ->route('admin.dashboard')
                ->with('error', __('errors.unauthorized'));
        });
    })->create();
