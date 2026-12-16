<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekPetugasKelurahan
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->session()->get('is_petugas_kelurahan') !== true) {
            return redirect()->route('admin.login')->withErrors([
                'password' => 'Silakan masukkan kata sandi petugas terlebih dahulu.',
            ]);
        }

        return $next($request);
    }
}