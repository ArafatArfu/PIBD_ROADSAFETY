<?php

use App\Http\Middleware\EnsureAdminAccount;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(
    basePath: dirname(__DIR__)
)
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(
        function (Middleware $middleware): void {
            /*
             * Register custom middleware aliases.
             */
            $middleware->alias([
                'admin.account' => EnsureAdminAccount::class,
            ]);

            /*
             * Redirect unauthenticated users to the correct
             * login page based on the requested section.
             */
            $middleware->redirectGuestsTo(
                function (Request $request): string {
                    if (
                        $request->is('admin') ||
                        $request->is('admin/*')
                    ) {
                        return route('admin.login');
                    }

                    return route('volunteer.login');
                }
            );
        }
    )
    ->withExceptions(
        function (Exceptions $exceptions): void {
            //
        }
    )
    ->create();