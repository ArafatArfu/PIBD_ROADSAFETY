<?php

namespace App\Http\Requests\Admin;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /**
     * Maximum failed login attempts.
     */
    private const MAX_ATTEMPTS = 5;

    /**
     * Lock duration in seconds.
     */
    private const LOCK_SECONDS = 60;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
            ],

            'password' => [
                'required',
                'string',
                'max:255',
            ],

            'remember' => [
                'nullable',
                'boolean',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'password.required' => 'Please enter your password.',
        ];
    }

    /**
     * Attempt to authenticate an administrator.
     *
     * @throws ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $email = Str::lower(
            trim((string) $this->input('email'))
        );

        $credentials = [
            'email' => $email,
            'password' => (string) $this->input('password'),
            'status' => 'active',

            function (Builder $query): void {
                $query->whereIn(
                    'account_type',
                    User::ADMIN_ACCOUNT_TYPES
                );
            },
        ];

        $authenticated = Auth::guard('admin')->attempt(
            $credentials,
            $this->boolean('remember')
        );

        if (! $authenticated) {
            RateLimiter::hit(
                $this->throttleKey(),
                self::LOCK_SECONDS
            );

            throw ValidationException::withMessages([
                'email' => 'The provided admin credentials are incorrect or the account is inactive.',
            ]);
        }

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Prevent excessive login attempts.
     *
     * @throws ValidationException
     */
    private function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts(
            $this->throttleKey(),
            self::MAX_ATTEMPTS
        )) {
            return;
        }

        $seconds = RateLimiter::availableIn(
            $this->throttleKey()
        );

        throw ValidationException::withMessages([
            'email' => "Too many login attempts. Please try again after {$seconds} seconds.",
        ]);
    }

    /**
     * Create a unique throttle key using email and IP.
     */
    private function throttleKey(): string
    {
        $email = Str::lower(
            trim((string) $this->input('email'))
        );

        return Str::transliterate(
            $email.'|'.$this->ip()
        );
    }
}