<?php

use App\Http\Middleware\ApplySiteSettings;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            Illuminate\Support\Facades\Route::middleware('web')
                ->prefix('admin')
                ->name('admin.')
                ->group(base_path('routes/admin.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [ApplySiteSettings::class]);
        $middleware->alias(['admin' => EnsureAdmin::class]);
        $middleware->redirectGuestsTo(fn () => route('admin.login'));
        $middleware->redirectUsersTo(fn () => route('admin.dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Any 404 on a GET request checks the admin-managed redirects first,
        // so renamed product/category/page URLs keep working.
        $exceptions->render(function (Symfony\Component\HttpKernel\Exception\NotFoundHttpException $e, Illuminate\Http\Request $request) {
            if (! $request->isMethod('GET') || $request->is('admin', 'admin/*')) {
                return null;
            }

            try {
                $redirect = App\Models\Redirect::where('from_path', App\Models\Redirect::normalisePath($request->getPathInfo()))->first();
            } catch (Throwable) {
                return null;
            }

            if (! $redirect) {
                return null;
            }

            $redirect->increment('hits', 1, ['last_hit_at' => now()]);

            return redirect($redirect->to_path, $redirect->status_code);
        });
    })->create();
