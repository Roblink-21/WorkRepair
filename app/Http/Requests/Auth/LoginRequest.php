<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'email' => ['required_without:company', 'nullable', 'string', 'email'],
            'company' => ['required_without:email', 'nullable', 'string'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @return void
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function authenticate()
    {
       $this->ensureIsNotRateLimited();

        $loginField = $this->input('email') ?? $this->input('company');

        $user = User::where('email', $loginField)
            ->orWhere('company', $loginField)
            ->first();

        if (!$user) {
            RateLimiter::hit($this->throttleKey());
            throw ValidationException::withMessages([
                ($this->input('email') ? 'email' : 'company') => __('auth.failed'),
            ]);
        }

    // Verificar la contraseña
    if (!Hash::check($this->input('password'), $user->password)) {
        RateLimiter::hit($this->throttleKey());
        throw ValidationException::withMessages([
            ($this->input('email') ? 'email' : 'company') => __('auth.failed'),
        ]);
    }

    // Verificar si el usuario está desactivado (no permitido)
     if ($user->state == "0") {
        RateLimiter::hit($this->throttleKey());
        throw ValidationException::withMessages([
            ($this->input('email') ? 'email' : 'company') => __('auth.not_allowed'),
        ]);
    }

    // Autenticar el usuario en Laravel
    Auth::login($user, $this->boolean('remember'));

    RateLimiter::clear($this->throttleKey());
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @return void
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function ensureIsNotRateLimited()
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     *
     * @return string
     */
    public function throttleKey()
    {
        $loginField = $this->input('email') ?? $this->input('company');
        return Str::lower($loginField).'|'.$this->ip();
    }
}