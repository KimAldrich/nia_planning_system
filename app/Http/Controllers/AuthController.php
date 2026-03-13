<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Resolution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{

    // 1. Show Login Page
    public function showLogin()
    {
        return view('auth.login');
    }

    // 2. Process Login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('dashboard'); // Sends them to the traffic director
        }

        return back()->withErrors(['email' => 'The provided credentials do not match our records.']);
    }

    // 3. Show Register Page
    public function showRegister()
    {
        return view('auth.register');
    }

    // 4. Process Registration
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:fs,rp_wsis,row,programming,contracts,pcr',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        Auth::login($user);
        return redirect()->route('dashboard');
    }

    // 5. Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    // 6. The Traffic Director (Sends users to their proper home)
    public function dashboard()
    {
        $role = Auth::user()->role;

        // return match ($role) {
        //     'fs' => redirect()->route('resolutions.index'),
        //     'rp_wsis' => redirect()->route('rp_wsis.index'),
        //     'programming' => redirect()->route('programming.index'),
        //     'contracts' => redirect()->route('contracts.index'),
        //     'pcr' => redirect()->route('pcr.index'),
        //     default => redirect('/login'),
        // };

        $resolutions = \App\Models\Resolution::orderBy('created_at', 'desc')->get();

        return view('dashboard', compact('resolutions'));
    }
}