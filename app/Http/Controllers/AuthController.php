<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin() {
        return view('auth.login');
    }

    public function login(Request $request) {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        if (Auth::attempt(['username' => $request->username, 'password' => $request->password])) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors(['loginError' => 'Username atau Password salah!']);
    }

    public function showRegister() {
        return view('auth.register');
    }

    public function register(Request $request) {
        $request->validate([
            'username' => 'required|unique:user',
            'password' => 'required|min:5',
            'email' => 'required|email|unique:user',
            'namaLengkap' => 'required',
            'alamat' => 'required',
        ]);

        User::create([
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'email' => $request->email,
            'namaLengkap' => $request->namaLengkap,
            'alamat' => $request->alamat,
            'role' => 'peminjam',
        ]);

        return redirect('/login')->with('success', 'Registrasi berhasil! Silahkan Login.');
    }
    
    public function showRegisterPetugas() {
        if (Auth::user()->role != 'admin') {
            return redirect('/dashboard')->with('error', 'Hanya Admin yang boleh menambah petugas.');
        }
        return view('auth.register_petugas');
    }

    public function storePetugas(Request $request) {
        $request->validate([
            'username' => 'required|unique:user',
            'password' => 'required|min:5',
            'email' => 'required|email|unique:user',
            'namaLengkap' => 'required',
            'alamat' => 'required',
        ]);

        User::create([
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'email' => $request->email,
            'namaLengkap' => $request->namaLengkap,
            'alamat' => $request->alamat,
            'role' => 'petugas', 
        ]);

        return redirect('/dashboard')->with('success', 'Akun Petugas berhasil didaftarkan!');
    }

    public function logout() {
        Auth::logout();
        return redirect('/login');
    }
}