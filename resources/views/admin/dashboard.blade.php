<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - SPKT</title>
    <link rel="icon" href="{{ asset('images/icon_presisi.png') }}" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        @media print {
            body { background-color: white !important; }
            /* Memastikan warna background pada kartu tetap tercetak (di browser berbasis Chromium) */
            * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            /* Memaksa grafik Chart.js tidak terpotong */
            canvas { min-height: 300px !important; }
        }
    </style>
</head>
<body class="bg-gray-100 flex flex-col md:flex-row min-h-screen">

    <aside class="w-full md:w-64 bg-blue-900 text-white flex flex-col shadow-lg transition-all z-20 print:hidden">
        <div class="p-4 md:p-6 flex justify-between items-center border-b border-blue-800">
            <div class="flex items-center gap-3 md:flex-col md:mx-auto md:gap-0">
                <img src="{{ asset('images/lambang_polri.png') }}" alt="Logo Polri" class="h-10 w-10 md:h-16 md:w-16 md:mb-3">
                <div class="text-left md:text-center">
                    <h2 class="text-xl md:text-2xl font-bold text-white">Halo, {{ Auth::user()->name }}</h2>
                    <p class="text-sm text-white-500">Selamat datang di panel kendali SPKT Polres Sukabumi Kota.</p>
                </div>
            </div>
            <button id="menuBtn" class="md:hidden text-white focus:outline-none">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
            </button>
        </div>

        <nav id="menu" class="hidden md:flex flex-col flex-1 p-4 space-y-2">
            <a href="/admin/dashboard" class="block py-2.5 px-4 rounded bg-blue-800 font-bold">📊 Dashboard</a>
            <a href="/admin/kelola-pengaduan" class="block py-2.5 px-4 rounded hover:bg-blue-800 transition">📂 Kelola Laporan</a>
            
            <form action="/logout" method="POST" class="mt-4 md:mt-auto">
                @csrf
                <button type="submit" class="w-full text-left py-2.5 px-4 rounded hover:bg-red-600 text-red-300 font-bold transition">🚪 Logout</button>
            </form>
        </nav>
    </aside>

    <main class="flex-1 p-4 md:p-8 w-full overflow-hidden print:w-full print:p-0 print:m-0">
        
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6">
            <div>
                <h2 class="text-xl md:text-2xl font-bold text-gray-700">Laporan Rekapitulasi Keamanan</h2>
                <p class="text-sm text-gray-500">Dicetak pada: {{ \Carbon\Carbon::now()->translatedFormat('d F Y, H:i') }} WIB</p>
            </div>
            
            <button onclick="window.print()" class="mt-4 sm:mt-0 bg-gray-800 hover:bg-black text-white font-bold py-2 px-4 rounded shadow-lg flex items-center gap-2 transition print:hidden">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                Cetak Dokumen
            </button>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 md:gap-6 mb-8">
            <div class="bg-white p-6 rounded-lg shadow border-l-4 border-yellow-500 print:border-l-4 print:border-gray-500 print:shadow-none print:border">
                <h3 class="text-gray-500 text-sm font-bold">Total Laporan Masuk</h3>
                <p class="text-3xl font-bold mt-2">{{ $totalMasuk ?? 0 }}</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow border-l-4 border-blue-500 print:border-l-4 print:border-gray-500 print:shadow-none print:border">
                <h3 class="text-gray-500 text-sm font-bold">Sedang Diproses</h3>
                <p class="text-3xl font-bold mt-2">{{ $totalProses ?? 0 }}</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow border-l-4 border-green-500 print:border-l-4 print:border-gray-500 print:shadow-none print:border">
                <h3 class="text-gray-500 text-sm font-bold">Selesai Ditangani</h3>
                <p class="text-3xl font-bold mt-2">{{ $totalSelesai ?? 0 }}</p>
            </div>
        </div>

        <div class="bg-white p-4 md:p-6 rounded-lg shadow w-full max-w-3xl overflow-x-auto print:shadow-none print:border print:max-w-full">
            <h3 class="text-gray-700 font-bold mb-4 text-sm md:text-base text-center">Grafik Kategori Gangguan Keamanan Bulan Ini</h3>
            <div class="relative w-full h-64 md:h-auto">
                <canvas id="statistikChart"></canvas>
            </div>
        </div>

        <div class="hidden print:block mt-16 text-right w-full">
            <p class="text-gray-800">Sukabumi, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
            <p class="text-gray-800 font-bold mb-20">Kepala SPKT Polres Sukabumi Kota</p>
            <p class="text-gray-800 font-bold underline">WAHYU INDRA PRAMUGARA</p>
            <p class="text-gray-800">IPTU / 73010230.</p>
        </div>

    </main>

    <script>
        document.getElementById('menuBtn').addEventListener('click', function() {
            const menu = document.getElementById('menu');
            menu.classList.toggle('hidden');
            menu.classList.toggle('flex');
        });

        const ctx = document.getElementById('statistikChart').getContext('2d');
        const statistikChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Kriminalitas', 'Ketertiban Umum'],
                datasets: [{
                    label: 'Jumlah Kejadian',
                    data: [{{ $jmlKriminalitas ?? 0 }}, {{ $jmlKetertiban ?? 0 }}],
                    backgroundColor: ['#ef4444', '#f59e0b'],
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } },
                // Mematikan animasi agar saat diprint grafik langsung muncul sempurna
                animation: { duration: 0 }
            }
        });
    </script>
</body>
</html>