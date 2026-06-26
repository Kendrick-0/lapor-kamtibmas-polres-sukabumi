<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    use HasFactory;

    protected $table = 'pengaduans';
    protected $fillable = [
        'pelapor_id', 'kategori_id', 'is_anonim', 'judul', 'deskripsi', // tambahkan is_anonim
        'foto_bukti', 'latitude', 'longitude', 'status', 'tanggapan', 'foto_tanggapan'
    ];

    // Relasi ke User (Pelapor)
    public function pelapor()
    {
        return $this->belongsTo(User::class, 'pelapor_id');
    }

    // Relasi ke Kategori
    public function kategori()
    {
        return $this->belongsTo(KategoriPengaduan::class, 'kategori_id');
    }
}