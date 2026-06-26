<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - Lapor Kamtibmas</title>
    <link rel="icon" href="{{ asset('images/icon_presisi.png') }}" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen py-10">
    <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md">
        <div class="text-center mb-6">
            <img src="{{ asset('images/lambang_polri.png') }}" alt="Logo Polri" class="h-16 w-16 mx-auto mb-2">
            <h1 class="text-2xl font-bold text-blue-800">DAFTAR AKUN BARU</h1>
        </div>
        
        <form action="/registrasi" method="POST">
            @csrf <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">NIK (16 Digit)</label>
                <input name="nik" class="border rounded w-full py-2 px-3 focus:ring-2 focus:ring-blue-500" type="text" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Nama Lengkap</label>
                <input name="name" class="border rounded w-full py-2 px-3 focus:ring-2 focus:ring-blue-500" type="text" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Nomor HP aktif</label>
                <input name="no_telepon" class="border rounded w-full py-2 px-3 focus:ring-2 focus:ring-blue-500" type="text" required>
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                <input name="email" class="border rounded w-full py-2 px-3 focus:ring-2 focus:ring-blue-500" type="email" required>
            </div>
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Password</label>
                <input name="password" class="border rounded w-full py-2 px-3 focus:ring-2 focus:ring-blue-500" type="password" required>
            </div>
            
            <button type="submit" class="bg-green-600 hover:bg-green-800 text-white font-bold py-2 px-4 rounded w-full">
                DAFTAR SEKARANG
            </button>
            <div class="text-center mt-4">
                <a class="text-sm text-blue-600 hover:text-blue-800" href="/login">Sudah punya akun? Masuk di sini</a>
            </div>
        </form>
    </div>
</body>
</html>