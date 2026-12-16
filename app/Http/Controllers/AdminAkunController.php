<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Pengaturan;
use Illuminate\Http\Request;

class AdminAkunController extends Controller
{
    public function index(Request $request)
    {
        return view('admin.akun', [
            'admins' => Admin::orderBy('nama')->get(),
            'saya' => $request->attributes->get('admin'),
        ]);
    }

    /** Mengganti kata sandi BERSAMA: berlaku untuk semua staf. */
    public function ubahPassword(Request $request)
    {
        $request->validate([
            'password_lama' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'max:72', 'confirmed'],
        ], [
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Pengulangan kata sandi baru tidak sama.',
        ]);

        if (! Pengaturan::sandiStafCocok($request->input('password_lama'))) {
            return back()->withErrors(['password_lama' => 'Kata sandi lama salah.']);
        }

        Pengaturan::ubahSandiStaf($request->input('password'));
        $request->session()->regenerate();

        return back()->with('status', 'Kata sandi bersama diperbarui. Semua staf memakai kata sandi baru ini.');
    }

    public function tambah(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:60'],
            'username' => ['required', 'alpha_dash', 'max:40', 'unique:admins,username'],
            'email' => ['nullable', 'email', 'max:80'],
        ]);

        Admin::create($data);

        return back()->with('status', 'Staf baru ditambahkan. Beri tahu username dan kata sandi bersama.');
    }

    public function setujui(Admin $admin)
    {
        $admin->update(['status' => 'aktif']);

        return back()->with('status', 'Akun '.$admin->username.' disetujui dan sekarang bisa masuk.');
    }

    public function hapus(Request $request, Admin $admin)
    {
        if ($admin->id === $request->attributes->get('admin')->id) {
            return back()->withErrors(['hapus' => 'Anda tidak bisa menghapus akun sendiri.']);
        }

        $admin->delete();

        return back()->with('status', 'Staf dihapus.');
    }
}
