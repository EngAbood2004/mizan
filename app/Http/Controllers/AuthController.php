<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\User;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => __('These credentials do not match our records.')])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:255', function (string $attribute, mixed $value, Closure $fail) {
                if (User::where('email', $value)->exists()) {
                    $fail(__('This email is already registered.'));
                }
            }],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        // The password is hashed by the model cast.
        $user = User::create($data + ['locale' => app()->getLocale()]);

        // Every new user starts with a usable workspace, in their own language.
        Category::seedDefaultsFor($user);
        $user->accounts()->create(['name' => __('Main account'), 'type' => 'checking', 'opening_balance' => 0]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')
            ->with('status', __('Welcome to Mizan. Add your first transaction to get started.'));
    }

    public function logout(Request $request): RedirectResponse
    {
        $locale = app()->getLocale();

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $request->session()->put('locale', $locale); // keep the language on the sign-in page

        return redirect()->route('login');
    }
}
