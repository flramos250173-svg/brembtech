<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\Rules\Password as PasswordRule;

class AuthController extends Controller
{
    public function showLogin() { return view('auth.login'); }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Mali ang email o password.'])->onlyInput('email');
        }

        $request->session()->regenerate();
        $user = $request->user();
        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'login',
            'details' => 'User logged in',
            'ip_address' => $request->ip(),
        ]);
        if ($user->role === 'admin') return redirect()->route('admin.dashboard');
        if ($user->role === 'seller') return redirect()->route('seller.dashboard');
        if ($user->role === 'delivery') return redirect()->route('delivery.dashboard');
        return redirect()->route('buyer.dashboard');
    }

    public function showRegister() { return view('auth.register'); }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', 'in:buyer,seller,delivery'],
            'phone' => ['required_if:role,delivery', 'nullable', 'string', 'max:30'],
            'address' => ['required_if:role,delivery', 'nullable', 'string', 'max:2000'],
            'password' => ['required', 'confirmed', PasswordRule::min(8)],
        ]);
        $user = User::create($data);
        Auth::login($user);
        $request->session()->regenerate();
        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'account_registered',
            'details' => 'New ' . $user->role . ' account registered',
            'ip_address' => $request->ip(),
        ]);
        $dashboard = match ($user->role) {
            'seller' => 'seller.dashboard',
            'delivery' => 'delivery.dashboard',
            default => 'buyer.dashboard',
        };
        return redirect()->route($dashboard)->with('success', 'Matagumpay ang registration.');
    }

    public function logout(Request $request)
    {
        if ($user = $request->user()) {
            ActivityLog::create([
                'user_id' => $user->id,
                'action' => 'logout',
                'details' => 'User logged out',
                'ip_address' => $request->ip(),
            ]);
            if ($user->role === 'delivery') {
                $user->update([
                    'delivery_latitude' => null,
                    'delivery_longitude' => null,
                    'delivery_location_updated_at' => null,
                ]);
            }
        }
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home')->with('success', 'Naka-logout ka na.');
    }

    public function showForgotPassword() { return view('auth.forgot-password'); }

    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => ['required', 'email']]);
        $status = Password::sendResetLink($request->only('email'));
        return back()->with($status === Password::RESET_LINK_SENT ? 'success' : 'error', __($status));
    }
}

