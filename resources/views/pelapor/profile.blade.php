<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Lapor Kamtibmas</title>
    <link rel="icon" href="{{ asset('images/icon_presisi.png') }}" type="image/png">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 flex flex-col min-h-screen">
    <header class="bg-blue-700 text-white p-4 flex justify-between items-center shadow-md">
        <div class="flex items-center gap-3">
            <a href="/pelapor/dashboard" class="font-bold text-lg hover:text-blue-200">&larr;</a>
            <h1 class="text-xl font-bold tracking-wider">Lapor Kamtibmas</h1>
        </div>
        <div class="flex items-center gap-4 text-sm">
            <a href="/pelapor/profil" class="font-semibold underline hover:text-blue-200 transition">Profil Saya</a>
            <a href="/" class="underline hover:text-blue-200 transition">Logout</a>
        </div>
    </header>

    <main class="p-4 max-w-xl mx-auto mt-6 mb-10 w-full flex-grow">
        
        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm text-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white p-8 rounded-lg shadow-md border border-gray-100">
            <div class="text-center mb-8">
                <div class="relative w-28 h-28 mx-auto mb-4 group">
                    @if($user->foto_profil)
                        <img src="{{ asset('uploads/profile/' . $user->foto_profil) }}" alt="Foto Profil" class="w-28 h-28 rounded-full object-cover border-4 border-white shadow-lg">
                    @else
                        <div class="w-28 h-28 rounded-full bg-blue-100 text-blue-800 text-4xl font-bold flex items-center justify-center border-4 border-white shadow-lg">
                            {{ substr($user->name, 0, 1) }}
                        </div>
                    @endif
                    <a href="/pelapor/profil/edit" class="absolute bottom-0 right-0 bg-blue-600 text-white p-2.5 rounded-full shadow hover:bg-blue-800 transition transform hover:scale-110">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                    </a>
                </div>
                <h2 class="text-2xl font-bold text-gray-800">{{ $user->name }}</h2>
                <p class="text-sm text-gray-500 mt-1">Role: {{ ucfirst($user->role) }} | Bergabung: {{ $user->created_at->format('d M Y') }}</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="space-y-4">
                    <h3 class="font-bold text-gray-600 mb-2">Data Diri</h3>
                    <div>
                        <p class="text-xs text-gray-500 font-semibold">NIK (16 Digit)</p>
                        <p class="text-base text-gray-800 font-semibold">{{ $user->nik }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 font-semibold">Nomor HP aktif</p>
                        <p class="text-base text-gray-800 font-semibold">{{ $user->no_telepon }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 font-semibold">Email</p>
                        <p class="text-base text-gray-800 font-semibold">{{ $user->email }}</p>
                    </div>
                </div>
                
                <div class="space-y-4">
                    <h3 class="font-bold text-gray-600 mb-2">Aksi Akun</h3>
                    <a href="/pelapor/profil/edit" class="block w-full text-center bg-blue-600 hover:bg-blue-800 text-white font-semibold py-3 rounded-lg shadow transition transform hover:scale-105">
                        Edit Data Diri
                    </a>
                    <a href="/pelapor/profil/password" class="block w-full text-center bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-3 rounded-lg shadow transition">
                        Ganti Password
                    </a>
                </div>
            </div>
        </div>

    </main>

</body>
</html>