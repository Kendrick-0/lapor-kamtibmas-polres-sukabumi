<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengaduan - SPKT</title>
    <link rel="icon" href="{{ asset('images/icon_presisi.png') }}" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
</head>
<body class="bg-gray-100 flex flex-col md:flex-row min-h-screen">

    <aside class="w-full md:w-64 bg-blue-900 text-white flex flex-col shadow-lg transition-all z-20">
        <div class="p-4 md:p-6 flex justify-between items-center border-b border-blue-800">
            <div class="flex items-center gap-3 md:flex-col md:mx-auto md:gap-0">
                <img src="{{ asset('images/lambang_polri.png') }}" alt="Logo Polri" class="h-10 w-10 md:h-16 md:w-16 md:mb-3">
                <div class="mb-6">
                    <h2 class="text-xl md:text-2xl font-bold text-white-700">Daftar Pengaduan Masuk</h2>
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
        
        <div class="flex items-center mb-6">
            <a href="/admin/kelola-pengaduan" class="text-blue-700 hover:text-blue-900 font-bold text-xl mr-4">&larr; Kembali</a>
            <h2 class="text-xl md:text-2xl font-bold text-gray-700">Detail Laporan: {{ $pengaduan->judul }}</h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            <div class="bg-white rounded-lg shadow-md p-6 border border-gray-100">
                <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Informasi Laporan</h3>
                
                <div class="mb-4">
                    <p class="text-sm text-gray-500 font-bold">Tanggal Masuk</p>
                    <p class="text-gray-800">{{ $pengaduan->created_at->format('d F Y, H:i') }} WIB</p>
                </div>
                
                <div class="mb-4">
                    <p class="text-sm text-gray-500 font-bold">Kategori Kejadian</p>
                    <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-gray-700 mr-2 mb-2">{{ $pengaduan->kategori->nama_kategori }}</span>
                </div>

                <div class="mb-4">
                    <p class="text-sm text-gray-500 font-bold">Status Saat Ini</p>
                    @if($pengaduan->status == 'Terkirim')
                        <span class="bg-yellow-200 text-yellow-800 py-1 px-3 rounded text-sm font-bold">Terkirim</span>
                    @elseif($pengaduan->status == 'Diproses')
                        <span class="bg-blue-200 text-blue-800 py-1 px-3 rounded text-sm font-bold">Sedang Diproses</span>
                    @elseif($pengaduan->status == 'Selesai')
                        <span class="bg-green-200 text-green-800 py-1 px-3 rounded text-sm font-bold">Selesai Ditangani</span>
                    @else
                        <span class="bg-red-200 text-red-800 py-1 px-3 rounded text-sm font-bold">{{ $pengaduan->status }}</span>
                    @endif
                </div>
                
                <div class="mb-6">
                    <p class="text-sm text-gray-500 font-bold">Deskripsi / Kronologi Kejadian</p>
                    <div class="bg-gray-50 p-4 rounded border text-gray-700 mt-1">
                        {{ $pengaduan->deskripsi }}
                    </div>
                </div>

            <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Data Pelapor</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-500 font-bold">Nama Lengkap</p>
                        @if($pengaduan->is_anonim)
                            <span class="text-red-600 italic text-sm font-semibold">Anonim (Dirahasiakan)</span>
                        @else
                            <p class="text-gray-800">{{ $pengaduan->pelapor->name }}</p>
                        @endif
                    </div>
                    
                    <div>
                        <p class="text-sm text-gray-500 font-bold">NIK</p>
                        @if($pengaduan->is_anonim)
                            <span class="text-red-600 italic text-sm">Dirahasiakan</span>
                        @else
                            <p class="text-gray-800">{{ $pengaduan->pelapor->nik }}</p>
                        @endif
                    </div>
                    
                    <div>
                        <p class="text-sm text-gray-500 font-bold">Nomor HP / WhatsApp</p>
                        @if($pengaduan->is_anonim)
                            <span class="text-red-600 italic text-sm">Dirahasiakan</span>
                        @else
                            <p class="text-gray-800">{{ $pengaduan->pelapor->no_telepon }}</p>
                            
                            @php
                                $nomor_wa = $pengaduan->pelapor->no_telepon;
                                if(substr($nomor_wa, 0, 1) == '0') {
                                    $nomor_wa = '62' . substr($nomor_wa, 1);
                                }
                                $pesan = "Halo Sdr/i *" . $pengaduan->pelapor->name . "*. Ini adalah pesan otomatis dari *SPKT Polres Sukabumi Kota*. \n\nLaporan Anda dengan judul *" . $pengaduan->judul . "* saat ini berstatus: *" . $pengaduan->status . "*. \n\nTerima kasih atas partisipasi Anda menjaga Kamtibmas.";
                            @endphp
                            
                            <a href="https://wa.me/{{ $nomor_wa }}?text={{ urlencode($pesan) }}" target="_blank" class="inline-flex items-center gap-1 bg-green-500 hover:bg-green-700 text-white px-2 py-1 rounded text-xs font-bold mt-1 transition">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.573-.187-.981-.342-1.714-.649-2.816-2.421-2.902-2.536-.086-.115-.694-.925-.694-1.765 0-.84.44-1.258.591-1.421.151-.163.328-.204.436-.204.108 0 .216 0 .307.005.101.005.234-.038.358.261.129.313.44.1.077.514.161.579.204.64.248.115.086.115.118.232.062.299-.056.241-.115.485-.292.176-.135.344-.457.733-.902.164-.187.275-.386.383-.615.108-.229.138-.344.062-.511-.076-.164-.326-.791-.45-1.082z"/></svg>
                                Kirim Notif WA
                            </a>
                        @endif
                    </div>
                    
                    <div>
                        <p class="text-sm text-gray-500 font-bold">Email</p>
                        @if($pengaduan->is_anonim)
                            <span class="text-red-600 italic text-sm">Dirahasiakan</span>
                        @else
                            <p class="text-gray-800">{{ $pengaduan->pelapor->email }}</p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-white rounded-lg shadow-md p-6 border border-gray-100">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Foto Bukti Kejadian</h3>
                    @if($pengaduan->foto_bukti)
                        <img src="{{ asset('uploads/bukti/' . $pengaduan->foto_bukti) }}" alt="Foto Bukti" class="w-full h-auto max-h-80 object-contain rounded border bg-gray-100">
                    @else
                        <div class="w-full h-40 bg-gray-100 flex items-center justify-center rounded border text-gray-500">Tidak ada foto bukti.</div>
                    @endif
                </div>

                <div class="bg-white rounded-lg shadow-md p-6 border border-gray-100">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Titik Lokasi Kejadian</h3>
                    @if($pengaduan->latitude && $pengaduan->longitude)
                        <div id="map" class="w-full h-64 rounded border z-0 mb-2"></div>
                        <p class="text-xs text-gray-500">Koordinat: {{ $pengaduan->latitude }}, {{ $pengaduan->longitude }}</p>
                    @else
                        <div class="w-full h-40 bg-gray-100 flex items-center justify-center rounded border text-gray-500">Lokasi GPS tidak dilampirkan.</div>
                    @endif
                </div>
                <div class="bg-blue-50 rounded-lg shadow-md p-6 border border-blue-200 mt-6">
                    <h3 class="text-lg font-bold text-blue-900 mb-4 border-b border-blue-200 pb-2">Berikan Tanggapan & Update Status</h3>
                    
                    <form action="/admin/update-status/{{ $pengaduan->id }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Ubah Status Laporan</label>
                            <select name="status" class="border rounded w-full py-2 px-3 bg-white focus:ring-2 focus:ring-blue-500">
                                <option value="Terkirim" {{ $pengaduan->status == 'Terkirim' ? 'selected' : '' }}>Terkirim (Belum Diproses)</option>
                                <option value="Diproses" {{ $pengaduan->status == 'Diproses' ? 'selected' : '' }}>Sedang Diproses (Petugas Meluncur)</option>
                                <option value="Selesai" {{ $pengaduan->status == 'Selesai' ? 'selected' : '' }}>Selesai Ditangani</option>
                                <option value="Ditolak" {{ $pengaduan->status == 'Ditolak' ? 'selected' : '' }}>Laporan Ditolak/Palsu</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Pesan Tanggapan (Opsional)</label>
                            <textarea name="tanggapan" rows="3" class="border rounded w-full py-2 px-3 bg-white focus:ring-2 focus:ring-blue-500" placeholder="Misal: Petugas sedang menuju ke lokasi...">{{ $pengaduan->tanggapan }}</textarea>
                        </div>

                        <div class="mb-6">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Lampirkan Foto Kegiatan/Petugas (Opsional)</label>
                            @if($pengaduan->foto_tanggapan)
                                <div class="mb-2 text-sm text-green-600 font-semibold flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                    Foto tanggapan sudah dilampirkan sebelumnya.
                                </div>
                            @endif
                            <input type="file" name="foto_tanggapan" accept="image/*" class="border rounded w-full py-2 px-3 bg-white">
                            <p class="text-xs text-gray-500 mt-1">*Upload foto baru akan menimpa foto lama.</p>
                        </div>

                        <button type="submit" class="w-full bg-blue-700 hover:bg-blue-900 text-white font-bold py-2.5 rounded shadow transition">
                            KIRIM TANGGAPAN
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </main>

    @if($pengaduan->latitude && $pengaduan->longitude)
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Ambil koordinat dari database
            var lat = {{ $pengaduan->latitude }};
            var lng = {{ $pengaduan->longitude }};
            
            // Inisialisasi peta
            var map = L.map('map').setView([lat, lng], 15);
            
            // Render layer OpenStreetMap
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '© OpenStreetMap'
            }).addTo(map);
            
            // Tambahkan Pin/Marker merah di titik kejadian
            L.marker([lat, lng]).addTo(map)
                .bindPopup('<b>Titik Lokasi Kejadian</b><br>{{ addslashes($pengaduan->judul) }}')
                .openPopup();
        });
    </script>
    @endif

    <script>
        document.getElementById('menuBtn').addEventListener('click', function() {
            const menu = document.getElementById('menu');
            menu.classList.toggle('hidden');
            menu.classList.toggle('flex');
        });
    </script>
</body>
</html>