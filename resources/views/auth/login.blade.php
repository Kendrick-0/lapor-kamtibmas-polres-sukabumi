<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Lapor Kamtibmas</title>
    <link rel="icon" href="{{ asset('images/icon_presisi.png') }}" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md">
            <div class="text-center mb-8">
                <img src="{{ asset('images/lambang_polri.png') }}" alt="Logo Polri" class="h-20 w-20 mx-auto mb-4">
                <h1 class="text-2xl font-bold text-blue-800">LAPOR KAMTIBMAS</h1>
                <p class="text-gray-500 text-sm mt-2">Polres Sukabumi Kota</p>
            </div>
        <form action="/login" method="POST">
            @csrf @if(session('error'))
                <div class="bg-red-100 text-red-700 p-2 rounded mb-4 text-sm text-center">
                    {{ session('error') }}
                </div>
            @endif
            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-2 rounded mb-4 text-sm text-center">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">NIK</label>
                <input name="nik" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500" type="text" placeholder="Masukkan NIK Anda" required>
            </div>
            <div class="mb-6">
                <div class="flex items-center justify-between mb-2">
                    <label class="block text-gray-700 text-sm font-bold">Password</label>
                    <a href="/lupa-password" class="text-sm text-blue-600 hover:text-blue-800 font-semibold transition">Lupa Password?</a>
                </div>
                <input name="password" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 mb-3 focus:outline-none focus:ring-2 focus:ring-blue-500" type="password" placeholder="********" required>
            </div>
            <button class="bg-blue-600 hover:bg-blue-800 text-white font-bold py-2 px-4 rounded w-full" type="submit">
                MASUK
            </button>
            <div class="text-center mt-4">
                <a class="inline-block align-baseline font-bold text-sm text-blue-600 hover:text-blue-800" href="/registrasi">
                    Belum punya akun? Daftar di sini
                </a>
            </div>
        </form>
    </div>
</body>
</html>