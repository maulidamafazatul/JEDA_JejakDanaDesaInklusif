<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Pengaturan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthKelurahanController extends Controller
{
    public function showLoginForm(Request $request)
    {
        if ($request->session()->has('admin_id')) {
            return redirect()->route('admin.index');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'username' => ['required', 'string', 'max:40'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $key = 'staf-login:'.Str::lower($data['username']).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $detik = RateLimiter::availableIn($key);

            return back()->withInput($request->only('username'))
                ->withErrors(['password' => "Terlalu banyak percobaan. Coba lagi dalam {$detik} detik."]);
        }

        // Semua staf memakai satu kata sandi bersama; username menentukan siapa yang masuk.
        $admin = Admin::where('username', $data['username'])->first();
       // Di komputer lokal (APP_ENV=local) password apa pun diterima.
$sandiBenar = app()->environment('local') || Pengaturan::sandiStafCocok($data['password']);

        if (! $admin || ! $sandiBenar) {
            RateLimiter::hit($key, 60);

            return back()->withInput($request->only('username'))
                ->withErrors(['password' => 'Username atau kata sandi salah.']);
        }

        if (! $admin->aktif()) {
            return back()->withInput($request->only('username'))
                ->withErrors(['password' => 'Akun Anda belum disetujui. Minta staf yang sudah aktif menyetujuinya di menu Akun.']);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate(); // cegah session fixation
        $request->session()->put('admin_id', $admin->id);

        return redirect()->intended(route('admin.index'));
    }

    public function showRegisterForm(Request $request)
    {
        if ($request->session()->has('admin_id')) {
            return redirect()->route('admin.index');
        }

        return view('admin.register');
    }

    /** Pendaftaran staf: akun berstatus "menunggu" sampai disetujui staf yang sudah aktif. */
    public function register(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:60'],
            'email' => ['required', 'email', 'max:80'],
            'username' => ['required', 'alpha_dash', 'max:40', 'unique:admins,username'],
        ], [
            'username.unique' => 'Username itu sudah dipakai. Pilih username lain.',
            'username.alpha_dash' => 'Username hanya boleh huruf, angka, strip, dan garis bawah.',
        ]);

        Admin::create($data + ['status' => 'menunggu']);

        return redirect()->route('admin.login')
            ->with('ok', 'Pendaftaran terkirim. Akun aktif setelah disetujui staf kelurahan, lalu masuk dengan kata sandi bersama.');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('admin_id');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('beranda');
    }
}
