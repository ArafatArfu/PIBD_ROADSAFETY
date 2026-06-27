<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminAccount
{
    /**
     * Ensure the authenticated account is an active administrator.
     *
     * @param Closure(Request): Response $next
     */
    public function handle(
        Request $request,
        Closure $next
    ): Response|RedirectResponse {
        $admin = Auth::guard('admin')->user();

        if (
            ! $admin ||
            ! $admin->isAdmin() ||
            ! $admin->isActive()
        ) {
            Auth::guard('admin')->logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('admin.login')
                ->withErrors([
                    'email' => 'You are not authorized to access the administration panel.',
                ]);
        }

        return $next($request);
    }
}