<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pelapor</title>
    <link rel="icon" href="{{ asset('images/icon_presisi.png') }}" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 flex flex-col min-h-screen">
    <header class="bg-blue-700 text-white p-4 flex justify-between items-center shadow-md">
        <div class="flex items-center gap-3">
            <h1 class="text-xl font-bold tracking-wider">Lapor Kamtibmas</h1>
        </div>
        
        <div class="flex items-center gap-3 md:gap-5 text-sm">
            <a href="/pelapor/profil" class="flex items-center gap-2 font-semibold hover:bg-blue-600 transition bg-blue-800 py-1.5 px-3 md:px-4 rounded-full shadow-inner border border-blue-600">
                @if(Auth::user()->foto_profil)
                    <img src="{{ asset('uploads/profile/' . Auth::user()->foto_profil) }}" alt="Avatar" class="w-6 h-6 md:w-7 md:h-7 rounded-full object-cover border border-white">
                @else
                    <div class="w-6 h-6 md:w-7 md:h-7 rounded-full bg-white text-blue-800 font-bold flex items-center justify-center text-xs">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                @endif
                <span class="hidden sm:inline">Profil Saya</span>
            </a>
            
            <form action="/logout" method="POST" class="m-0">
                @csrf
                <button type="submit" class="flex items-center gap-1.5 text-white hover:text-red-300 transition font-semibold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    <span class="hidden sm:inline">Keluar</span>
                </button>
            </form>
        </div>
    </header>

    <main class="p-4 max-w-lg mx-auto mt-6 mb-10 w-full flex-grow">
        <h2 class="text-lg text-gray-700 mb-4">Selamat datang, <span class="font-bold">{{ Auth::user()->name }}!</span></h2>
        
        <a href="/pelapor/buat-pengaduan" class="block w-full text-center bg-blue-700 hover:bg-blue-900 text-white font-bold py-3 rounded-lg shadow mb-8 transition">
            + BUAT PENGADUAN BARU
        </a>

        <h3 class="font-bold text-gray-600 mb-3">Status Laporan Anda</h3>
        
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
            <div class="bg-white p-4 rounded-lg shadow border-l-4 border-yellow-500">
                <p class="text-xs text-gray-500 font-semibold">Terkirim</p>
                <p class="text-3xl font-bold mt-1 text-gray-800">{{ $totalTerkirim }}</p>
            </div>
            
            <div class="bg-white p-4 rounded-lg shadow border-l-4 border-blue-500">
                <p class="text-xs text-gray-500 font-semibold">Sedang Diproses</p>
                <p class="text-3xl font-bold mt-1 text-gray-800">{{ $totalProses }}</p>
            </div>
            
            <div class="bg-white p-4 rounded-lg shadow border-l-4 border-green-500">
                <p class="text-xs text-gray-500 font-semibold">Selesai</p>
                <p class="text-3xl font-bold mt-1 text-gray-800">{{ $totalSelesai }}</p>
            </div>
        </div>
        
        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm text-sm">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm text-sm">
                {{ session('error') }}
            </div>
        @endif

    </main>
    <h3 class="font-bold text-gray-600 mt-10 mb-4 border-b pb-2">Riwayat Pengaduan Anda</h3>
        
        <div class="space-y-4">
            @forelse($pengaduans as $p)
                <div class="bg-white p-5 rounded-lg shadow border border-gray-100 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            @if($p->status == 'Terkirim')
                                <span class="bg-yellow-100 text-yellow-800 py-0.5 px-2 rounded text-xs font-bold">Terkirim</span>
                            @elseif($p->status == 'Diproses')
                                <span class="bg-blue-100 text-blue-800 py-0.5 px-2 rounded text-xs font-bold animate-pulse">Diproses</span>
                            @elseif($p->status == 'Selesai')
                                <span class="bg-green-100 text-green-800 py-0.5 px-2 rounded text-xs font-bold">Selesai</span>
                            @endif
                            <span class="text-xs text-gray-500">{{ $p->created_at->format('d M Y, H:i') }}</span>
                        </div>
                        <h4 class="font-bold text-gray-800 text-lg">{{ $p->judul }}</h4>
                        <p class="text-sm text-gray-600 mt-1">{{ Str::limit($p->deskripsi, 60) }}</p>
                    </div>

                    <button onclick="bukaTanggapan('{{ $p->id }}')" class="bg-gray-100 hover:bg-gray-200 text-blue-700 font-bold py-2 px-4 rounded text-sm transition whitespace-nowrap border border-gray-300 shadow-sm">
                        Lihat Tanggapan
                    </button>
                </div>

                <div id="modal-{{ $p->id }}" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
                    <div class="bg-white w-full max-w-md rounded-xl shadow-2xl overflow-hidden relative">
                        <div class="bg-blue-800 text-white p-4 flex justify-between items-center">
                            <h3 class="font-bold text-lg">Tanggapan Petugas</h3>
                            <button onclick="tutupTanggapan('{{ $p->id }}')" class="text-white hover:text-red-300 text-2xl font-bold leading-none">&times;</button>
                        </div>
                        
                        <div class="p-6">
                            @if($p->tanggapan == null && $p->foto_tanggapan == null)
                                <div class="text-center py-6">
                                    <div class="text-4xl mb-3">⏳</div>
                                    <p class="text-gray-500">Belum ada tanggapan dari petugas. Laporan Anda sedang dalam antrean verifikasi.</p>
                                </div>
                            @else
                                @if($p->tanggapan)
                                    <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded mb-4">
                                        <p class="text-sm font-bold text-blue-800 mb-1">Pesan dari SPKT:</p>
                                        <p class="text-gray-700 text-sm">{{ $p->tanggapan }}</p>
                                    </div>
                                @endif
                                
                                @if($p->foto_tanggapan)
                                    <p class="text-sm font-bold text-gray-700 mb-2">Lampiran Foto Kegiatan:</p>
                                    <img src="{{ asset('uploads/tanggapan/' . $p->foto_tanggapan) }}" alt="Foto Petugas" class="w-full h-48 object-cover rounded border bg-gray-100 shadow-sm">
                                @endif
                            @endif
                        </div>
                        
                        <div class="bg-gray-50 p-4 border-t text-right">
                            <button onclick="tutupTanggapan('{{ $p->id }}')" class="bg-gray-600 hover:bg-gray-800 text-white px-4 py-2 rounded shadow transition">Tutup</button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center p-6 bg-white rounded shadow border border-gray-100">
                    <p class="text-gray-500">Anda belum pernah membuat laporan pengaduan.</p>
                </div>
            @endforelse
        </div>

        <script>
            function bukaTanggapan(id) {
                document.getElementById('modal-' + id).classList.remove('hidden');
            }
            function tutupTanggapan(id) {
                document.getElementById('modal-' + id).classList.add('hidden');
            }
        </script>
</body>
</html>