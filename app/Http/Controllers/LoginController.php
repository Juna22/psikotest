<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    public function index()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required'],
            'password' => ['required']
        ]);
        // Coba login ke internal terlebih dahulu
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('dashboard');
        }

        // Jika login internal gagal, coba login ke API eksternal
        $response = Http::post('http://192.168.50.192/HRMS-Arwana/public/api/fetch-login', [
            'username' => $request->username,
            'password' => $request->password,
        ]);

        if ($response->successful()) {
            $data = $response->json();
            $token = $data['token'];
            $user = $data['user'];

            // Simpan token & user di session
            Session::put('user', [               
                'user' => $user,
                'token' => $token
            ]);

            return redirect()->route('dashboard');
        }

        // Jika keduanya gagal
        return response()->json(['error' => 'Login gagal, periksa kembali email dan password'], 401);
    }

    public function logout(Request $request)
    {
        Session::forget('user');
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}