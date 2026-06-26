<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ganti Password - Lapor Kamtibmas</title>
    <link rel="icon" href="{{ asset('images/icon_presisi.png') }}" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 flex flex-col min-h-screen">
    <header class="bg-blue-700 text-white p-4 flex justify-between items-center shadow-md sticky top-0 z-50">
        <div class="flex items-center gap-3">
            <a href="/pelapor/profil" class="font-bold text-lg hover:text-blue-200">&larr;</a>
            <h1 class="text-xl font-bold tracking-wider">Lapor Kamtibmas</h1>
        </div>
        <div class="flex items-center gap-4 text-sm">
            <a href="/" class="underline hover:text-blue-200 transition">Logout</a>
        </div>
    </header>

    <main class="p-4 max-w-xl mx-auto mt-6 mb-10 w-full flex-grow">
        
        @if($errors->any())
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded shadow-sm text-sm">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/pelapor/profil/update-password" method="POST" class="bg-white p-8 rounded-lg shadow-md border border-gray-100">
            @csrf
            
            <div class="mb-8 text-center">
                <div class="w-16 h-16 mx-auto bg-gray-100 text-gray-600 rounded-full flex items-center justify-center mb-4 shadow-sm border border-gray-200">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                </div>
                <h2 class="text-2xl font-bold text-gray-800">Ganti Password</h2>
                <p class="text-sm text-gray-500 mt-1">Pastikan password baru Anda minimal 6 karakter.</p>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Password Saat Ini</label>
                <input name="current_password" class="border rounded w-full py-2.5 px-4 text-gray-700 focus:ring-2 focus:ring-blue-500 transition" type="password" placeholder="Masukkan password lama" required>
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Password Baru</label>
                <input name="new_password" class="border rounded w-full py-2.5 px-4 text-gray-700 focus:ring-2 focus:ring-blue-500 transition" type="password" placeholder="Masukkan password baru" required>
            </div>
            
            <div class="mb-8">
                <label class="block text-gray-700 text-sm font-bold mb-2">Konfirmasi Password Baru</label>
                <input name="new_password_confirmation" class="border rounded w-full py-2.5 px-4 text-gray-700 focus:ring-2 focus:ring-blue-500 transition" type="password" placeholder="Ulangi password baru" required>
            </div>
            
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-800 text-white font-bold py-3 px-4 rounded-full text-lg shadow transition transform hover:scale-105">
                PERBARUI PASSWORD
            </button>
        </form>

    </main>
</body>
</html>