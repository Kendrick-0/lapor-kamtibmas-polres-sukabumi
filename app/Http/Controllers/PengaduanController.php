<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;
use App\Models\KategoriPengaduan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PengaduanController extends Controller
{
    // Menampilkan halaman Dashboard Pelapor
    public function dashboardPelapor()
    {
        // 1. Ambil laporan milik pengguna yang sedang login
        $pengaduans = Pengaduan::where('pelapor_id', Auth::id())->orderBy('created_at', 'desc')->get();
        
        // 2. Hitung statistik untuk kartu dashboard secara dinamis dari Database
        $totalTerkirim = $pengaduans->where('status', 'Terkirim')->count();
        $totalProses = $pengaduans->where('status', 'Diproses')->count(); // Tambahan baru
        $totalSelesai = $pengaduans->where('status', 'Selesai')->count();

        // 3. Mengirim total statistik dan data laporan (jika nanti ingin ditampilkan daftar) ke View
        return view('pelapor.dashboard', compact('totalTerkirim', 'totalProses', 'totalSelesai', 'pengaduans'));
    }

    // Menampilkan Form Pembuatan Laporan
    public function create()
    {
        // Ambil data kategori dari database untuk diisi ke dropdown form
        $kategoris = KategoriPengaduan::all();
        return view('pelapor.create', compact('kategoris'));
    }

    // Menyimpan Data Laporan ke Database
    public function store(Request $request)
    {
        // 1. Validasi inputan form
        $request->validate([
            'judul' => 'required|string|max:150',
            'kategori_id' => 'required|exists:kategori_pengaduans,id',
            'deskripsi' => 'required',
            'foto_bukti' => 'required|image|mimes:jpeg,png,jpg|max:2048', // Maksimal 2MB
            'latitude' => 'nullable|string',
            'longitude' => 'nullable|string',
        ]);

        // 2. Proses Upload Foto ke folder public/uploads/bukti
        $nama_file = null;
        if ($request->hasFile('foto_bukti')) {
            $file = $request->file('foto_bukti');
            $nama_file = time() . '_' . $file->getClientOriginalName();
            // Simpan foto di public/uploads/bukti
            $file->move(public_path('uploads/bukti'), $nama_file);
        }

        // 3. Simpan data ke tabel pengaduans
        Pengaduan::create([
            'pelapor_id' => Auth::id(), // Ambil ID user yang sedang login
            'kategori_id' => $request->kategori_id,
            'is_anonim' => $request->has('is_anonim') ? true : false, // Tangkap data checkbox
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'foto_bukti' => $nama_file, // Simpan nama file fotonya saja
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'status' => 'Terkirim'
        ]);

        return redirect('/pelapor/dashboard')->with('success', 'Pengaduan berhasil dikirim!');
    }
}