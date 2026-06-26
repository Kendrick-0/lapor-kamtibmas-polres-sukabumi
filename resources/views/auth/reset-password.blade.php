<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Password Baru - Lapor Kamtibmas</title>
    <link rel="icon" href="{{ asset('images/icon_presisi.png') }}" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen py-10">
    <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md border-t-4 border-green-500">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Buat Password Baru</h1>
            <p class="text-gray-500 text-sm mt-2">Silakan masukkan password baru untuk akun Anda.</p>
        </div>
        
        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4 text-sm text-center font-semibold">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm text-center font-semibold">
                {{ $errors->first() }}
            </div>
        @endif
        
        <form action="/reset-password" method="POST">
            @csrf 
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Password Baru</label>
                <input name="password" class="border rounded w-full py-2.5 px-3 focus:ring-2 focus:ring-green-500" type="password" required>
            </div>
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Konfirmasi Password Baru</label>
                <input name="password_confirmation" class="border rounded w-full py-2.5 px-3 focus:ring-2 focus:ring-green-500" type="password" required>
            </div>
            
            <button type="submit" class="bg-green-600 hover:bg-green-800 text-white font-bold py-2.5 px-4 rounded w-full transition">
                SIMPAN PASSWORD BARU
            </button>
        </form>
    </div>
</body>
</html>