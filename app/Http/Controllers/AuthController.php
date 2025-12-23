<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required','email'],
            'password' => ['required','min:6'],
        ]);

        if (!Auth::attempt($validated, true)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid email or password.',
            ], 401);
        }

        $request->session()->regenerate();
        $role = Auth::user()->role;
        $redirect = match ($role) {
            'admin' => '/admin/dashboard',
            'company' => '/company/dashboard',
            default => '/customer/dashboard',
        };

        return response()->json([
            'success' => true,
            'message' => 'Login successful.',
            'redirect' => $redirect,
            'role' => $role,
        ]);
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required','string','max:100'],
            'email' => ['required','email','max:150','unique:users,email'],
            'password' => ['required','min:6','confirmed'],
            'role' => ['required', Rule::in(['customer','company','admin'])],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);
        Auth::login($user);
        $redirect = match ($user->role) {
            'admin' => '/admin/dashboard',
            'company' => '/company/dashboard',
            default => '/customer/dashboard',
        };

        return response()->json([
            'success' => true,
            'message' => 'Account created successfully.',
            'redirect' => $redirect,
        ], 201);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
