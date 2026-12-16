<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class AdminAuthController extends Controller
{
    public function form(Request $request)
    {
        if ($request->session()->get('is_petugas_kelurahan') === true) {
            return redirect()->route('admin.index');
        }

        return view('admin.login'); // sesuaikan bila login.blade.php ada di folder lain
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'password' => ['required', 'string'],
        ], [
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $key = 'admin-login:'.$request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $detik = RateLimiter::availableIn($key);

            return back()->withErrors([
                'password' => "Terlalu banyak percobaan. Coba lagi dalam {$detik} detik.",
            ]);
        }

        $sharedPassword = config('services.kelurahan.password', env('KELURAHAN_SHARED_PASSWORD'));

        if (! is_string($sharedPassword) || $sharedPassword === '' || ! hash_equals($sharedPassword, $data['password'])) {
            RateLimiter::hit($key, 60);

            return back()->withErrors([
                'password' => 'Kata sandi yang Anda masukkan salah.',
            ]);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate(); // cegah session fixation
        $request->session()->put('is_petugas_kelurahan', true);

        return redirect()->intended(route('admin.index'));
    }

    public function logout(Request $request)
    {
        $request->session()->forget('is_petugas_kelurahan');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('beranda');
    }
}