<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {
    $user = Auth::user();
    $role = $user->role->title;

    switch ($role) {
            case 'admin':
                return redirect()->route('admin.dashboard')->with('success', 'Kamu berhasil login');
            case 'pelanggan':
                return redirect()->route('pelanggan.dashboard')->with('success', 'Kamu berhasil login');
            case 'driver':
                return redirect()->route('driver.dashboard')->with('success', 'Kamu berhasil login');
            case 'owner':
                return redirect()->route('owner.dashboard')->with('success', 'Kamu berhasil login');

        }
    }


        return back()->withErrors(['email' => 'Email atau password salah.']);
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    
public function register(Request $request)
{
    $data = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users,email',
        'password' => 'required|string|min:6|confirmed',
    ]);

    $user = User::create([
        'name' => $data['name'],
        'email' => $data['email'],
        'password' => Hash::make($data['password']),
        'm_role_tab_id' => 1, // ID role pelanggan
    ]);

    Auth::login($user);
    $request->session()->regenerate();

    return redirect()
        ->route('pelanggan.dashboard')
        ->with('success', 'Pendaftaran berhasil. Selamat datang!');
}

    public function logout(Request $request)
    {
    Auth::logout(); // Logout pengguna dari guard 'web'

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/login')->with('success', 'Berhasil logout');
    }
}
