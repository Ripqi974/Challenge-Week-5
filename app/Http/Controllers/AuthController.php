<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        // Jika sudah login
        if (session()->has('user')) {
            return redirect()->route('products');
        }

        return view('login');
    }

    public function login(Request $request)
    {
        $valid_user = "admin";
        $valid_pass = "123";

        if (
            $request->username == $valid_user &&
            $request->password == $valid_pass
        ) {

            // Simpan session
            session(['user' => $request->username]);

            return redirect()->route('products');
        }

        // Jika gagal
        return back()->with(
            'error',
            'Username atau Password salah!'
        );
    }

    public function showRegister()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|min:3',
            'password' => 'required|min:3',
            'g-recaptcha-response' => 'required'
        ]);

        // Verifikasi reCAPTCHA
        $response = Http::asForm()->post(
            'https://www.google.com/recaptcha/api/siteverify',
            [
                'secret' => env('RECAPTCHA_SECRET_KEY'),
                'response' => $request->input('g-recaptcha-response'),
                'remoteip' => $request->ip(),
            ]
        );

        $responseData = $response->json();

        if (
            !$response->successful() ||
            !$responseData['success']
        ) {

            return back()
                ->withErrors([
                    'g-recaptcha-response' =>
                    'Validasi reCAPTCHA gagal! Anda robot?'
                ])
                ->withInput();
        }

        return redirect()->route('login')
            ->with('success', 'Register berhasil!');
    }

    public function logout()
    {
        session()->forget('user');

        return redirect()->route('login');
    }
}