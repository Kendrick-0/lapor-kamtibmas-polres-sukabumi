<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - Lapor Kamtibmas</title>
    <link rel="icon" href="{{ asset('images/icon_presisi.png') }}" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen py-10">
    <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md border-t-4 border-blue-700">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Verifikasi Data Akun</h1>
            <p class="text-gray-500 text-sm mt-2">Masukkan NIK dan Email yang terdaftar untuk mereset password Anda.</p>
        </div>
        
        @if(session('error'))
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm text-center font-semibold">
                {{ session('error') }}
            </div>
        @endif
        
        <form action="/lupa-password" method="POST">
            @csrf 
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">NIK (16 Digit)</label>
                <input name="nik" class="border rounded w-full py-2.5 px-3 focus:ring-2 focus:ring-blue-500" type="text" required>
            </div>
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Email Terdaftar</label>
                <input name="email" class="border rounded w-full py-2.5 px-3 focus:ring-2 focus:ring-blue-500" type="email" required>
            </div>
            
            <button type="submit" class="bg-blue-600 hover:bg-blue-800 text-white font-bold py-2.5 px-4 rounded w-full transition">
                VERIFIKASI DATA
            </button>
            <div class="text-center mt-4">
                <a class="text-sm text-gray-600 hover:text-blue-800" href="/login">&larr; Kembali ke Login</a>
            </div>
        </form>
    </div>
</body>
</html>