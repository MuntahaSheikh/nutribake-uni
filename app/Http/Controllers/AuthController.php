<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->merge([
            'name'  => trim((string) $request->input('name')),
            'email' => strtolower(trim((string) $request->input('email'))),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255', "regex:/^[\\pL\\s.'-]+$/u"],
            'email' => ['required', 'string', 'email:rfc', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'confirmed', Password::min(8)->mixedCase()->numbers()],
            'nutrition_focus' => ['nullable', 'string', 'max:255'],
        ], [
            'name.min' => 'Your full name must be at least 2 characters.',
            'name.regex' => 'Name may only contain letters, spaces, dots, hyphens, and apostrophes.',
            'email.email' => 'Please provide a valid email address.',
            'email.unique' => 'An account with this email already exists.',
            'password.confirmed' => 'Password confirmation does not match.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'nutrition_focus' => $validated['nutrition_focus'] ?? 'High Prebiotic Fiber (Gut Health)',
            'role' => 'user',
            'fiber_target' => 30.0,
        ]);

        Auth::login($user);

        $redirectUrl = $request->input('redirect_to') === 'checkout'
            ? route('checkout')
            : route('userportal');

        return response()->json([
            'success' => true,
            'message' => 'Account registered successfully!',
            'redirect' => $redirectUrl
        ]);
    }

    public function login(Request $request)
    {
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email'))),
        ]);

        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string', 'min:6'],
        ], [
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'password.required' => 'Please enter your password.',
            'password.min' => 'Password must be at least 6 characters.',
        ]);

        $throttleKey = Str::transliterate($credentials['email'] . '|' . $request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return response()->json([
                'success' => false,
                'message' => "Too many sign-in attempts. Please wait {$seconds} seconds and try again.",
            ], 429);
        }

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();

            $defaultRedirect = Auth::user()->role === 'admin' ? route('admin') : route('userportal');
            $redirectUrl = $request->input('redirect_to') === 'checkout'
                ? route('checkout')
                : $defaultRedirect;

            return response()->json([
                'success' => true,
                'message' => 'Signed in successfully!',
                'redirect' => $redirectUrl
            ]);
        }

        RateLimiter::hit($throttleKey, 60);

        return response()->json([
            'success' => false,
            'message' => 'The provided credentials do not match our records.',
            'errors' => [
                'email' => ['Please check your email or password and try again.'],
            ],
        ], 422);
    }

    public function updateTarget(Request $request)
    {
        $validated = $request->validate([
            'target' => ['required', 'numeric', 'min:20', 'max:45'],
        ]);

        if (Auth::check()) {
            $user = Auth::user();
            $user->fiber_target = (float) $validated['target'];
            $user->save();
        }

        return response()->json(['success' => true]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}