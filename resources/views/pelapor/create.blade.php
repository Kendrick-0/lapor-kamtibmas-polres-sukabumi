<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Pengaduan</title>
    <link rel="icon" href="{{ asset('images/icon_presisi.png') }}" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
</head>
<body class="bg-gray-50">
    <header class="bg-blue-700 text-white p-4 flex items-center shadow-md">
        <a href="/pelapor/dashboard" class="mr-4 font-bold text-lg">&larr;</a>
        <h1 class="text-xl font-semibold">Form Pengaduan</h1>
    </header>

    <main class="p-4 max-w-lg mx-auto mt-4 mb-10">
        <!-- === BANNER PANGGILAN DARURAT 110 === -->
        <div class="bg-red-50 border-l-4 border-red-600 p-4 mb-6 rounded-lg shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4 animate-pulse-slow">
            <div class="text-center sm:text-left">
                <h3 class="font-bold text-red-800 text-lg flex items-center justify-center sm:justify-start gap-2">
                    <span class="text-2xl">🚨</span> Kondisi Darurat?
                </h3>
                <p class="text-xs text-red-600 mt-1 font-medium">Jika nyawa terancam atau butuh respons instan detik ini juga, jangan gunakan form ini. Segera telepon Call Center Polri!</p>
            </div>
            
            <!-- Tombol tel:110 untuk langsung memanggil nomor di HP -->
            <a href="tel:110" class="w-full sm:w-auto text-center bg-red-600 hover:bg-red-800 text-white font-bold py-3 px-6 rounded-full shadow-lg transition transform hover:scale-105 whitespace-nowrap flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                Telepon 110
            </a>
        </div>
        <form action="/pelapor/submit-pengaduan" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-lg shadow">
            @csrf

            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Judul Laporan</label>
                <input name="judul" type="text" class="w-full border rounded p-2 focus:ring-2 focus:ring-blue-500" placeholder="Contoh: Pencurian Motor" required>
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Kategori Kejadian</label>
                <select name="kategori_id" class="w-full border rounded p-2 focus:ring-2 focus:ring-blue-500" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($kategoris as $k)
                        <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Deskripsi Kronologi</label>
                <textarea name="deskripsi" rows="4" class="w-full border rounded p-2 focus:ring-2 focus:ring-blue-500" placeholder="Ceritakan detail kejadian..." required></textarea>
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 font-bold mb-2">Foto Bukti</label>
                <input name="foto_bukti" type="file" accept="image/*" class="w-full border rounded p-2 bg-gray-50" required>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-bold mb-2">Lokasi Kejadian (Peta GPS)</label>
                
                <div id="map" class="w-full h-48 rounded border border-gray-300 mb-2 z-0"></div>
                
                <div class="flex space-x-2 mb-2">
                    <input type="text" id="latitude" name="latitude" class="w-1/2 border rounded p-2 bg-gray-100 text-sm text-gray-600" placeholder="Latitude (Garis Lintang)" readonly required>
                    <input type="text" id="longitude" name="longitude" class="w-1/2 border rounded p-2 bg-gray-100 text-sm text-gray-600" placeholder="Longitude (Garis Bujur)" readonly required>
                </div>
                
                <button type="button" onclick="getLocation()" class="w-full bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded text-sm transition flex items-center justify-center">
                    <span class="mr-2">📍</span> Ambil Titik Lokasi Saat Ini
                </button>
                <p class="text-xs text-gray-500 mt-1">*Anda juga bisa menggeser/klik pada area peta untuk mengubah titik lokasi secara manual.</p>
            </div>
            <div class="mb-6 flex items-center bg-yellow-50 p-3 rounded border border-yellow-200">
                <input type="checkbox" name="is_anonim" id="anonim" value="1" class="w-5 h-5 text-blue-600 rounded">
                <label for="anonim" class="ml-3 text-sm text-gray-700 font-semibold">
                    Sembunyikan identitas saya (Lapor Anonim)
                </label>
            </div>
            <button type="submit" class="w-full bg-blue-700 hover:bg-blue-900 text-white font-bold py-3 rounded text-lg transition shadow-lg mt-4">
                KIRIM PENGADUAN
            </button>
        </form>
    </main>

    <script>
        // Inisialisasi Peta (Default titik awal diarahkan ke tengah kota)
        let map = L.map('map').setView([-6.9222, 106.9286], 13);
        
        // Memanggil desain peta dari OpenStreetMap
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© OpenStreetMap'
        }).addTo(map);

        let marker;

        // Fungsi untuk memperbarui titik pin dan mengisi nilai input text
        function updateMarker(lat, lng) {
            if(marker) {
                map.removeLayer(marker);
            }
            marker = L.marker([lat, lng]).addTo(map);
            map.setView([lat, lng], 16);
            
            // Masukkan nilai ke input form
            document.getElementById('latitude').value = lat;
            document.getElementById('longitude').value = lng;
        }

        // Jika peta diklik manual oleh user
        map.on('click', function(e) {
            updateMarker(e.latlng.lat, e.latlng.lng);
        });

        // Fungsi Tombol "Ambil Lokasi Saat Ini" (Deteksi GPS HP/Laptop)
        function getLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position) {
                    updateMarker(position.coords.latitude, position.coords.longitude);
                }, function(error) {
                    alert("Gagal! Pastikan GPS/Location perangkat Anda aktif dan Anda memberikan izin akses lokasi pada browser.");
                });
            } else {
                alert("Browser Anda tidak mendukung fitur Geolocation.");
            }
        }
    </script>
</body>
</html>