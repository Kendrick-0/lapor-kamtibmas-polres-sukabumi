<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class ProfileController extends Controller
{
    // Menampilkan halaman profil saya
    public function index()
    {
        $user = Auth::user(); // Ambil data user yang sedang login
        return view('pelapor.profile', compact('user'));
    }

    // Menampilkan halaman form edit profil
    public function edit()
    {
        $user = Auth::user();
        return view('pelapor.profile-edit', compact('user'));
    }

    // === TAMBAHKAN FUNGSI INI DI SINI ===
    // Menampilkan halaman form ganti password
    public function editPassword()
    {
        return view('pelapor.password-edit');
    }

    // Memproses update data diri pelapor
    public function update(Request $request)
    {
        $user = Auth::user();

        // 1. Validasi input form
        $request->validate([
            'nik' => 'required|unique:users,nik,' . $user->id . '|max:16', // Nik harus unik kecuali untuk ID user ini sendiri
            'name' => 'required|string|max:100',
            'no_telepon' => 'required|max:15',
            'email' => 'required|email|unique:users,email,' . $user->id, // Email harus unik kecuali untuk ID user ini sendiri
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Max 2MB, hanya gambar
        ]);

        // 2. Proses upload foto profil baru
        if ($request->hasFile('foto_profil')) {
            // Hapus foto profil lama dari folder jika ada
            if ($user->foto_profil && Storage::exists('public/uploads/profile/' . $user->foto_profil)) {
                Storage::delete('public/uploads/profile/' . $user->foto_profil);
            }

            $file = $request->file('foto_profil');
            $nama_file = time() . '_' . $file->getClientOriginalName();
            // Simpan foto di public/uploads/profile
            $file->move(public_path('uploads/profile'), $nama_file);
            $user->foto_profil = $nama_file; // Simpan nama file fotonya saja di database
        }

        // 3. Update data diri user
        $user->nik = $request->nik;
        $user->name = $request->name;
        $user->no_telepon = $request->no_telepon;
        $user->email = $request->email;
        $user->save();

        return redirect('/pelapor/profil')->with('success', 'Profil Anda berhasil diperbarui!');
    }

    // (Opsional) Memproses update password jika dibutuhkan, agar lengkap
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        $user = Auth::user();

        // Cek apakah password saat ini benar
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini yang Anda masukkan salah!']);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return redirect('/pelapor/profil')->with('success', 'Password Anda berhasil diperbarui!');
    }
}