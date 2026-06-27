<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LoginRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the admin login page.
     */
    public function create(): View|RedirectResponse
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    /**
     * Process an admin login request.
     */
    public function store(
        LoginRequest $request
    ): RedirectResponse {
        $request->authenticate();

        /*
         * Regenerate the session after successful login
         * to prevent session fixation.
         */
        $request->session()->regenerate();

        return redirect()
            ->intended(route('admin.dashboard'))
            ->with(
                'success',
                'Welcome back. You have successfully logged in.'
            );
    }

    /**
     * Log the administrator out.
     */
    public function destroy(
        Request $request
    ): RedirectResponse {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('admin.login')
            ->with(
                'success',
                'You have successfully logged out.'
            );
    }
}