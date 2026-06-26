<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Laporan - SPKT</title>
    <link rel="icon" href="{{ asset('images/icon_presisi.png') }}" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex flex-col md:flex-row min-h-screen">

    <aside class="w-full md:w-64 bg-blue-900 text-white flex flex-col shadow-lg transition-all z-20">
        <div class="p-4 md:p-6 flex justify-between items-center border-b border-blue-800">
            <div class="flex items-center gap-3 md:flex-col md:mx-auto md:gap-0">
                <img src="{{ asset('images/lambang_polri.png') }}" alt="Logo Polri" class="h-10 w-10 md:h-16 md:w-16 md:mb-3">
                <div class="mb-6">
                    <h2 class="text-xl md:text-2xl font-bold text-white">Daftar Pengaduan Masuk</h2>
                    <p class="text-sm text-white-500">Petugas yang bertanggung jawab: <span class="font-bold text-white-900">{{ Auth::user()->name }}</span></p>
                </div>
            </div>
            <button id="menuBtn" class="md:hidden text-white focus:outline-none">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
            </button>
        </div>

        <nav id="menu" class="hidden md:flex flex-col flex-1 p-4 space-y-2">
            <a href="/admin/dashboard" class="block py-2.5 px-4 rounded hover:bg-blue-800 transition">📊 Dashboard</a>
            <a href="/admin/kelola-pengaduan" class="block py-2.5 px-4 rounded bg-blue-800 font-bold">📂 Kelola Laporan</a>
            
            <form action="/logout" method="POST" class="mt-4 md:mt-auto">
                @csrf
                <button type="submit" class="w-full text-left py-2.5 px-4 rounded hover:bg-red-600 text-red-300 font-bold transition">🚪 Logout</button>
            </form>
        </nav>
    </aside>

    <main class="flex-1 p-4 md:p-8 w-full overflow-hidden">
        <h2 class="text-xl md:text-2xl font-bold text-gray-700 mb-4 md:mb-6">Daftar Pengaduan Masuk</h2>
        
        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm flex justify-between items-center">
                <div><span class="font-bold">Berhasil!</span> {{ session('success') }}</div>
                <button onclick="this.parentElement.style.display='none'" class="text-green-700 font-bold text-xl">&times;</button>
            </div>
        @endif
        <div class="mb-6 bg-white p-4 rounded-lg shadow flex flex-col md:flex-row justify-between items-center gap-4 border border-gray-100">
            <form action="/admin/kelola-pengaduan" method="GET" class="flex flex-col sm:flex-row w-full md:w-auto gap-2">
                <input type="text" name="search" placeholder="Cari judul / pelapor..." value="{{ request('search') }}" class="border rounded p-2 focus:ring-blue-500 text-sm w-full sm:w-64">
                <select name="status" class="border rounded p-2 focus:ring-blue-500 text-sm">
                    <option value="Semua">Semua Status</option>
                    <option value="Terkirim" {{ request('status') == 'Terkirim' ? 'selected' : '' }}>Terkirim</option>
                    <option value="Diproses" {{ request('status') == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
                <button type="submit" class="bg-blue-800 text-white px-4 py-2 rounded text-sm font-bold hover:bg-blue-900 transition">Cari</button>
                @if(request('search') || request('status'))
                    <a href="/admin/kelola-pengaduan" class="bg-gray-200 text-gray-700 px-4 py-2 rounded text-sm font-bold hover:bg-gray-300 text-center">Reset</a>
                @endif
            </form>

            <a href="/admin/export-excel" class="bg-green-600 hover:bg-green-800 text-white font-bold py-2 px-4 rounded text-sm transition flex items-center gap-2 shadow-sm whitespace-nowrap">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Export Excel
            </a>
        </div>
        
        <div class="bg-white rounded-lg shadow w-full overflow-hidden">
            <div class="overflow-x-auto w-full">
                <table class="min-w-full bg-white whitespace-nowrap">
                    <thead class="bg-gray-800 text-white">
                        <tr>
                            <th class="py-3 px-4 text-left text-sm">No</th>
                            <th class="py-3 px-4 text-left text-sm">Tanggal</th>
                            <th class="py-3 px-4 text-left text-sm">Kategori</th>
                            <th class="py-3 px-4 text-left text-sm">Pelapor</th>
                            <th class="py-3 px-4 text-left text-sm">Status</th>
                            <th class="py-3 px-4 text-center text-sm">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-700 text-sm">
                        @foreach($pengaduans as $index => $p)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="py-3 px-4">{{ $index + 1 }}</td>
                            <td class="py-3 px-4">{{ $p->created_at->format('d-m-Y H:i') }}</td>
                            <td class="py-3 px-4 font-semibold">{{ $p->kategori->nama_kategori }}</td>
                            <td class="py-3 px-4">
                                @if($p->is_anonim)
                                    <span class="text-red-600 font-bold italic">Anonim (Dirahasiakan)</span>
                                @else
                                    {{ $p->pelapor->name }} <br>
                                    <span class="text-xs text-gray-500">{{ $p->pelapor->no_telepon }}</span>
                                @endif
                            </td>
                            <td class="py-3 px-4">
                                @if($p->status == 'Terkirim')
                                    <span class="bg-yellow-200 text-yellow-800 py-1 px-2 rounded text-xs font-bold">Terkirim</span>
                                @elseif($p->status == 'Diproses')
                                    <span class="bg-blue-200 text-blue-800 py-1 px-2 rounded text-xs font-bold">Diproses</span>
                                @elseif($p->status == 'Selesai')
                                    <span class="bg-green-200 text-green-800 py-1 px-2 rounded text-xs font-bold">Selesai</span>
                                @else
                                    <span class="bg-red-200 text-red-800 py-1 px-2 rounded text-xs font-bold">{{ $p->status }}</span>
                                @endif
                            </td>
                            <td class="py-3 px-4 text-center">
                                <div class="flex flex-col xl:flex-row items-center justify-center gap-2">
                                    <a href="/admin/kelola-pengaduan/{{ $p->id }}" class="bg-teal-600 hover:bg-teal-800 text-white py-1.5 px-3 rounded text-sm transition whitespace-nowrap shadow-sm">
                                        👁️ Detail
                                    </a>
                                    
                                    <form action="/admin/update-status/{{ $p->id }}" method="POST" class="flex items-center space-x-2">
                                        @csrf
                                        <select name="status" class="border rounded p-1.5 text-sm bg-gray-50 focus:ring-blue-500">
                                            <option value="Terkirim" {{ $p->status == 'Terkirim' ? 'selected' : '' }}>Terkirim</option>
                                            <option value="Diproses" {{ $p->status == 'Diproses' ? 'selected' : '' }}>Diproses</option>
                                            <option value="Selesai" {{ $p->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                            <option value="Ditolak" {{ $p->status == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                                        </select>
                                        <button type="submit" class="bg-blue-600 hover:bg-blue-800 text-white py-1.5 px-3 rounded text-sm transition shadow-sm">Simpan</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        document.getElementById('menuBtn').addEventListener('click', function() {
            const menu = document.getElementById('menu');
            menu.classList.toggle('hidden');
            menu.classList.toggle('flex');
        });
    </script>
</body>
</html>