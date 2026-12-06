<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'required' => config('wbs.login.validation_required'),
            'email.email' => config('wbs.login.validation_email'),
        ], [
            'email' => config('wbs.login.email'),
            'password' => config('wbs.login.password'),
        ]);

        $throttleKey = $this->throttleKey($request);
        $maxAttempts = (int) config('wbs.login.max_attempts');

        if (RateLimiter::tooManyAttempts($throttleKey, $maxAttempts)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()
                ->withErrors(['login_error' => str_replace(
                    ':seconds',
                    (string) $seconds,
                    config('wbs.login.errors.throttled'),
                )])
                ->onlyInput('email');
        }

        if (Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            RateLimiter::clear($throttleKey);

            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'));
        }

        RateLimiter::hit($throttleKey);

        $attempts = RateLimiter::attempts($throttleKey);
        $remaining = max(0, $maxAttempts - $attempts);

        $errorMessage = config('wbs.login.errors.incorrect');
        if ($remaining > 0) {
            $errorMessage .= str_replace(
                ':remaining',
                (string) $remaining,
                config('wbs.login.errors.remaining'),
            );
        } else {
            $errorMessage = config('wbs.login.errors.locked');
        }

        return back()
            ->withErrors(['login_error' => $errorMessage])
            ->onlyInput('email');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('auth.login');
    }

    protected function throttleKey(Request $request): string
    {
        return Str::transliterate(Str::lower($request->input('email')).'|'.$request->ip());
    }
}
