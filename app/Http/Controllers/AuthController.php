<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email'))),
        ]);

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();

            if (! $user->is_active) {
                Auth::logout();
                return back()->with('error', 'Your account has been deactivated. Please contact support.');
            }

            if ($user->isAdminOrCollaborator()) {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->intended(route('jewellery.home'))
                ->with('success', "Welcome back, {$user->name}!");
        }

        return back()->withErrors([
            'email' => 'Invalid email or password. Please check your credentials and try again.',
        ])->onlyInput('email');
    }

    public function demoLogin(string $role)
    {
        $roleKey = strtolower($role);
        $email = match ($roleKey) {
            'admin' => 'admin@rcjewellery.com',
            'demo' => 'demo@rcjewellery.com',
            'customer' => 'customer@rcjewellery.com',
            default => 'demo@rcjewellery.com',
        };

        $user = User::where('email', $email)->first();
        if (! $user && $roleKey === 'admin') {
            $user = User::create([
                'name' => 'RC Jewellery Admin',
                'email' => 'admin@rcjewellery.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+91 98765 43210',
                'is_active' => true,
                'verification_status' => 'approved',
            ]);
        } elseif (! $user && $roleKey === 'demo') {
            $user = User::create([
                'name' => 'Demo User',
                'email' => 'demo@rcjewellery.com',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'phone' => '+91 98765 00000',
                'is_active' => true,
                'verification_status' => 'approved',
            ]);
        } elseif (! $user && $roleKey === 'customer') {
            $user = User::create([
                'name' => 'Priya Sharma',
                'email' => 'customer@rcjewellery.com',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'phone' => '+91 98111 22334',
                'is_active' => true,
                'verification_status' => 'approved',
            ]);
        } elseif (! $user) {
            $user = User::where('role', 'customer')->first() ?? User::first();
        }

        if ($user) {
            Auth::login($user);
            request()->session()->regenerate();
            return $this->redirectBasedOnRole($user)->with('success', "Logged in as {$user->name} ({$user->role})");
        }

        return redirect()->route('login')->with('error', 'Demo user not found.');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email'))),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'customer',
            'phone' => $validated['phone'] ?? null,
            'verification_status' => 'approved',
            'is_active' => true,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('jewellery.home'))
            ->with('success', "Welcome to RC Jewellery, {$user->name}!");
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('jewellery.home')->with('success', 'You have been logged out.');
    }

    protected function redirectBasedOnRole(User $user)
    {
        if ($user->isAdminOrCollaborator()) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('jewellery.home');
    }
}
