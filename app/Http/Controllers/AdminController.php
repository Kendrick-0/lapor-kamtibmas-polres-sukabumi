<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;

class AdminController extends Controller
{
    // 1. Menampilkan Dashboard Statistik
    public function dashboard()
    {
        // Hitung total laporan untuk kartu rekapitulasi
        $totalMasuk = Pengaduan::count();
        $totalProses = Pengaduan::where('status', 'Diproses')->count();
        $totalSelesai = Pengaduan::where('status', 'Selesai')->count();

        // Hitung data untuk Grafik Chart.js berdasarkan Kategori
        // Asumsi ID 1: Kriminalitas, ID 2: Ketertiban Umum (Sesuaikan dengan data di database Anda)
        $jmlKriminalitas = Pengaduan::where('kategori_id', 1)->count();
        $jmlKetertiban = Pengaduan::where('kategori_id', 2)->count();

        return view('admin.dashboard', compact('totalMasuk', 'totalProses', 'totalSelesai', 'jmlKriminalitas', 'jmlKetertiban'));
    }

    // 2. Menampilkan Tabel Kelola Laporan
// 1. Update fungsi index untuk menangani Pencarian dan Filter
    public function index(Request $request)
    {
        $query = Pengaduan::with(['pelapor', 'kategori'])->orderBy('created_at', 'desc');

        // Jika ada pencarian judul atau nama pelapor
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('judul', 'like', "%{$search}%")
                ->orWhereHas('pelapor', function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
        }

        // Jika ada filter status
        if ($request->filled('status') && $request->status != 'Semua') {
            $query->where('status', $request->status);
        }

        $pengaduans = $query->get();
        return view('admin.index', compact('pengaduans'));
    }

    // 2. Fungsi Baru: Export ke CSV/Excel
    public function exportExcel()
    {
        $pengaduans = Pengaduan::with(['pelapor', 'kategori'])->orderBy('created_at', 'desc')->get();
        
        $filename = "Rekap_Pengaduan_SPKT.csv";
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use($pengaduans) {
            $file = fopen('php://output', 'w');
            // Header Kolom Excel
            fputcsv($file, ['No', 'Tanggal', 'Judul', 'Kategori', 'Pelapor', 'Status']);
            
            foreach ($pengaduans as $index => $p) {
                $namaPelapor = $p->is_anonim ? 'Anonim (Dirahasiakan)' : $p->pelapor->name;
                fputcsv($file, [
                    $index + 1,
                    $p->created_at->format('Y-m-d H:i'),
                    $p->judul,
                    $p->kategori->nama_kategori,
                    $namaPelapor,
                    $p->status
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // Menampilkan Detail Laporan Lengkap
    public function show($id)
    {
        // Cari laporan berdasarkan ID, muat juga relasi pelapor dan kategorinya
        $pengaduan = Pengaduan::with(['pelapor', 'kategori'])->findOrFail($id);
        
        return view('admin.show', compact('pengaduan'));
    }

    // 3. Memperbarui Status Laporan
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Terkirim,Diproses,Selesai,Ditolak',
            'tanggapan' => 'nullable|string',
            'foto_tanggapan' => 'nullable|image|mimes:jpeg,png,jpg|max:2048' // Max 2MB
        ]);

        $pengaduan = Pengaduan::findOrFail($id);
        $pengaduan->status = $request->status;

        // Jika admin mengisi teks tanggapan
        if ($request->filled('tanggapan')) {
            $pengaduan->tanggapan = $request->tanggapan;
        }

        // Jika admin mengunggah foto petugas/kegiatan
        if ($request->hasFile('foto_tanggapan')) {
            $file = $request->file('foto_tanggapan');
            $nama_file = time() . '_tanggapan_' . $file->getClientOriginalName();
            // Simpan foto di public/uploads/tanggapan
            $file->move(public_path('uploads/tanggapan'), $nama_file);
            $pengaduan->foto_tanggapan = $nama_file;
        }

        $pengaduan->save();

        return back()->with('success', 'Status dan Tanggapan berhasil dikirim ke Pelapor!');
    }
}