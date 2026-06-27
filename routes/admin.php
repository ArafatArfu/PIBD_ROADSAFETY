<?php

use App\Http\Controllers\Admin\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        /*
        |--------------------------------------------------------------------------
        | Admin Root
        |--------------------------------------------------------------------------
        */

        Route::get('/', function () {
            if (Auth::guard('admin')->check()) {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('admin.login');
        })->name('index');

        /*
        |--------------------------------------------------------------------------
        | Admin Guest Routes
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/login',
            [AuthenticatedSessionController::class, 'create']
        )->name('login');

        Route::post(
            '/login',
            [AuthenticatedSessionController::class, 'store']
        )->name('login.store');

        /*
        |--------------------------------------------------------------------------
        | Protected Admin Routes
        |--------------------------------------------------------------------------
        */

        Route::middleware([
            'auth:admin',
            'admin.account',
        ])->group(function (): void {
            Route::get(
                '/dashboard',
                [DashboardController::class, 'index']
            )->name('dashboard');

            Route::post(
                '/logout',
                [AuthenticatedSessionController::class, 'destroy']
            )->name('logout');
        });
    });