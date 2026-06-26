<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Memproses Registrasi
    public function registerPost(Request $request)
    {
        $request->validate([
            'nik' => 'required|unique:users,nik|max:16',
            'name' => 'required|string|max:100',
            'no_telepon' => 'required|max:15',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6'
        ]);

        User::create([
            'nik' => $request->nik,
            'name' => $request->name,
            'no_telepon' => $request->no_telepon,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'pelapor' // Default role
        ]);

        return redirect('/login')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    // Memproses Login
    public function loginPost(Request $request)
    {
        $credentials = $request->validate([
            'nik' => 'required',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Cek role untuk diarahkan ke dashboard yang sesuai
            if (Auth::user()->role === 'admin') {
                return redirect()->intended('/admin/dashboard');
            }
            
            return redirect()->intended('/pelapor/dashboard');
        }

        return back()->with('error', 'NIK atau Password salah!');
    }

    // Memproses Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
    // 1. Menampilkan Form Verifikasi Data
    public function forgotPassword()
    {
        return view('auth.forgot-password');
    }

    // 2. Memproses Pengecekan NIK dan Email
    public function verifyForgotPassword(Request $request)
    {
        $request->validate([
            'nik' => 'required',
            'email' => 'required|email'
        ]);

        // Cari user yang NIK dan Email-nya cocok
        $user = User::where('nik', $request->nik)->where('email', $request->email)->first();

        if ($user) {
            // Jika cocok, simpan ID user ke dalam session sementara
            session(['reset_user_id' => $user->id]);
            return redirect('/reset-password')->with('success', 'Data ditemukan! Silakan buat password baru Anda.');
        }

        return back()->with('error', 'Gagal! NIK dan Email tidak terdaftar atau tidak cocok.');
    }

    // 3. Menampilkan Form Input Password Baru
    public function resetPasswordForm()
    {
        // Cegah akses langsung jika belum verifikasi
        if (!session('reset_user_id')) {
            return redirect('/lupa-password')->with('error', 'Silakan verifikasi data Anda terlebih dahulu.');
        }
        return view('auth.reset-password');
    }

    // 4. Memproses Penyimpanan Password Baru
    public function updateForgottenPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|min:6|confirmed' // 'confirmed' akan mengecek field 'password_confirmation'
        ]);

        // Cari user berdasarkan session
        $user = User::find(session('reset_user_id'));
        $user->password = Hash::make($request->password);
        $user->save();

        // Hapus session karena proses sudah selesai
        session()->forget('reset_user_id');

        return redirect('/login')->with('success', 'Password berhasil direset! Silakan login dengan password baru.');
    }   
}