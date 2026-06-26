<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil Saya - Lapor Kamtibmas</title>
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

        <form action="/pelapor/profil/update" method="POST" enctype="multipart/form-data" class="bg-white p-8 rounded-lg shadow-md border border-gray-100 mb-8">
            @csrf
            
            <div class="text-center mb-10">
                <div class="relative w-28 h-28 mx-auto mb-4 group cursor-pointer" onclick="document.getElementById('foto_profil').click()">
                    @if($user->foto_profil)
                        <img id="profilePreview" src="{{ asset('uploads/profile/' . $user->foto_profil) }}" alt="Foto Profil" class="w-28 h-28 rounded-full object-cover border-4 border-white shadow-lg">
                    @else
                        <div id="profilePreviewInisial" class="w-28 h-28 rounded-full bg-blue-100 text-blue-800 text-4xl font-bold flex items-center justify-center border-4 border-white shadow-lg">
                            {{ substr($user->name, 0, 1) }}
                        </div>
                    @endif
                    <input name="foto_profil" type="file" id="foto_profil" accept="image/*" class="hidden" onchange="previewImage(this)">
                    <div class="absolute bottom-0 right-0 bg-blue-600 text-white p-2.5 rounded-full shadow group-hover:bg-blue-800 transition transform group-hover:scale-110">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                    </div>
                </div>
                <h2 class="text-2xl font-bold text-gray-800">{{ $user->name }}</h2>
                <p class="text-xs text-gray-500 mt-1">*Klik pada foto untuk mengunggah foto profil baru (Max 2MB)</p>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">NIK (16 Digit)</label>
                <input name="nik" class="border rounded w-full py-2.5 px-4 text-gray-700 focus:ring-2 focus:ring-blue-500 transition" type="text" value="{{ old('nik', $user->nik) }}" required>
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Nama Lengkap</label>
                <input name="name" class="border rounded w-full py-2.5 px-4 text-gray-700 focus:ring-2 focus:ring-blue-500 transition" type="text" value="{{ old('name', $user->name) }}" required>
            </div>
            
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Nomor HP aktif</label>
                <input name="no_telepon" class="border rounded w-full py-2.5 px-4 text-gray-700 focus:ring-2 focus:ring-blue-500 transition" type="text" value="{{ old('no_telepon', $user->no_telepon) }}" required>
            </div>
            
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                <input name="email" class="border rounded w-full py-2.5 px-4 text-gray-700 focus:ring-2 focus:ring-blue-500 transition" type="email" value="{{ old('email', $user->email) }}" required>
            </div>
            
            <button type="submit" class="w-full bg-green-600 hover:bg-green-800 text-white font-bold py-3 px-4 rounded-full text-lg shadow transition transform hover:scale-105">
                SIMPAN PERUBAHAN
            </button>
        </form>

    </main>
    
    <script>
        function previewImage(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    var preview = document.getElementById('profilePreview');
                    if (preview) {
                        preview.setAttribute('src', e.target.result);
                    } else {
                        // Jika inisial yang tampil, ganti dengan gambar baru
                        var inisial = document.getElementById('profilePreviewInisial');
                        if (inisial) {
                            var img = document.createElement('img');
                            img.setAttribute('id', 'profilePreview');
                            img.setAttribute('src', e.target.result);
                            img.setAttribute('alt', 'Foto Profil');
                            img.setAttribute('class', 'w-28 h-28 rounded-full object-cover border-4 border-white shadow-lg');
                            inisial.parentElement.replaceChild(img, inisial);
                        }
                    }
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>

</body>
</html>