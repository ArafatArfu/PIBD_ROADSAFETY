<?php

use Illuminate\Support\Facades\Route;

Route::prefix('volunteer')
    ->name('volunteer.')
    ->group(function (): void {
        Route::view('/login', 'volunteer.placeholder', [
            'title' => 'Volunteer Login',
            'description' => 'Mobile OTP login will be implemented in the Volunteer Authentication phase.',
        ])->name('login');

        Route::view('/register', 'volunteer.placeholder', [
            'title' => 'Volunteer Registration',
            'description' => 'The complete volunteer registration form will be added in the registration phase.',
        ])->name('register');

        Route::view('/dashboard', 'volunteer.placeholder', [
            'title' => 'Volunteer Dashboard',
            'description' => 'Volunteer dashboard access will require authentication.',
        ])->name('dashboard');
    });