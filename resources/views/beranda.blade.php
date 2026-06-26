<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - Lapor Kamtibmas Polres Sukabumi Kota</title>
    
    <!-- Favicon Logo Polri -->
    <link rel="icon" href="{{ asset('images/icon_presisi.png') }}" type="image/png">
    
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 flex flex-col min-h-screen relative">

    <!-- Navbar -->
    <header class="bg-blue-800 text-white shadow-md sticky top-0 z-40">
        <div class="container mx-auto px-4 py-4 flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/lambang_polri.png') }}" alt="Logo Polri" class="h-10 w-10">
                <div class="font-bold text-lg md:text-xl tracking-wider text-center">
                    LAPOR KAMTIBMAS
                </div>
            </div>
            <div class="flex items-center gap-4 text-sm md:text-base">
                <a href="/login" class="hover:text-blue-200 font-semibold transition py-2">Masuk Akun</a>
                <a href="/registrasi" class="bg-white text-blue-800 px-4 py-2 rounded-full font-bold hover:bg-gray-100 transition shadow">Daftar</a>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <main class="container mx-auto px-6 py-10 md:py-16 flex flex-col md:flex-row items-center relative z-10">
        <!-- Teks Kiri -->
        <div class="w-full md:w-1/2 mb-10 md:mb-0 text-center md:text-left">
            <h1 class="text-3xl md:text-5xl font-extrabold text-gray-800 leading-tight mb-4">
                Layanan Pengaduan Keamanan Masyarakat
            </h1>
            <p class="text-base md:text-lg text-gray-600 mb-8 leading-relaxed">
                Platform resmi Kepolisian Resor Sukabumi Kota untuk memfasilitasi pelaporan masyarakat terkait tindak kriminalitas, gangguan ketertiban umum, dan kecelakaan secara cepat, aman, dan transparan.
            </p>
            
            <div class="flex flex-col sm:flex-row flex-wrap items-center justify-center md:justify-start gap-3">
                <a href="/login" class="w-full sm:w-auto text-center bg-blue-700 text-white px-6 py-3 rounded-lg font-bold hover:bg-blue-900 transition shadow">
                    Buat Pengaduan
                </a>
                
                <!-- TOMBOL SOS DI HERO SECTION -->
                <a href="tel:110" class="w-full sm:w-auto text-center bg-red-600 text-white px-6 py-3 rounded-lg font-bold hover:bg-red-800 transition shadow flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                    Darurat 110
                </a>

                <a href="#alur" class="w-full sm:w-auto text-center text-blue-700 font-semibold hover:bg-blue-50 px-6 py-3 rounded-lg transition">
                    Pelajari Alur &rarr;
                </a>
            </div>
        </div>
        
        <!-- Ilustrasi Kanan -->
        <div class="w-full md:w-1/2 flex justify-center">
            <img src="{{ asset('images/110.png') }}" alt="Call Center 110" class="w-full max-w-sm h-64 md:h-80 object-cover rounded-2xl border-4 border-white shadow-xl">
        </div>
    </main>

    <!-- Section Alur Laporan -->
    <section id="alur" class="bg-white py-16 shadow-inner">
        <div class="container mx-auto px-6">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-800">Bagaimana Alur Laporannya?</h2>
                <p class="text-gray-600 mt-4">Pahami 4 langkah mudah untuk melaporkan gangguan keamanan di lingkungan Anda.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Langkah 1 -->
                <div class="bg-gray-50 p-6 rounded-xl border border-gray-100 text-center hover:shadow-lg transition">
                    <div class="w-16 h-16 mx-auto bg-blue-100 text-blue-800 rounded-full flex items-center justify-center text-2xl font-bold mb-4 shadow-sm">1</div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2">Login / Daftar Akun</h3>
                    <p class="text-sm text-gray-600">Masuk ke sistem menggunakan NIK atau daftar jika belum memiliki akun.</p>
                </div>
                <!-- Langkah 2 -->
                <div class="bg-gray-50 p-6 rounded-xl border border-gray-100 text-center hover:shadow-lg transition">
                    <div class="w-16 h-16 mx-auto bg-blue-100 text-blue-800 rounded-full flex items-center justify-center text-2xl font-bold mb-4 shadow-sm">2</div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2">Tulis Kronologi</h3>
                    <p class="text-sm text-gray-600">Isi formulir pengaduan, unggah foto bukti, dan tentukan titik GPS.</p>
                </div>
                <!-- Langkah 3 -->
                <div class="bg-gray-50 p-6 rounded-xl border border-gray-100 text-center hover:shadow-lg transition">
                    <div class="w-16 h-16 mx-auto bg-yellow-100 text-yellow-700 rounded-full flex items-center justify-center text-2xl font-bold mb-4 shadow-sm">3</div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2">Verifikasi SPKT</h3>
                    <p class="text-sm text-gray-600">Laporan Anda akan diverifikasi dan diproses oleh Admin SPKT.</p>
                </div>
                <!-- Langkah 4 -->
                <div class="bg-gray-50 p-6 rounded-xl border border-gray-100 text-center hover:shadow-lg transition">
                    <div class="w-16 h-16 mx-auto bg-green-100 text-green-700 rounded-full flex items-center justify-center text-2xl font-bold mb-4 shadow-sm">4</div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2">Tindak Lanjut</h3>
                    <p class="text-sm text-gray-600">Petugas ke lapangan. Status laporan diperbarui beserta foto petugas.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white text-center py-6 mt-auto">
        <p class="text-xs md:text-sm">&copy; 2026 Polres Sukabumi Kota. Semua Hak Dilindungi.</p>
    </footer>

    <!-- ========================================== -->
    <!-- TOMBOL SOS MELAYANG (FLOATING ACTION BUTTON) -->
    <!-- ========================================== -->
    <a href="tel:110" class="fixed bottom-6 right-6 md:bottom-10 md:right-10 bg-red-600 hover:bg-red-800 text-white p-4 rounded-full shadow-2xl z-50 flex items-center justify-center group transition-all duration-300 animate-bounce hover:animate-none">
        <!-- Ikon Telepon -->
        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
        <!-- Teks Muncul Saat di Hover -->
        <span class="max-w-0 overflow-hidden whitespace-nowrap group-hover:max-w-xs transition-all duration-500 ease-in-out font-bold text-lg group-hover:ml-2">
            PANGGIL 110
        </span>
    </a>

</body>
</html>