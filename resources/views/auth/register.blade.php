<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REGISTER - SIPENA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen py-10">
    @include('components.loader')

    <div class="w-full max-w-md bg-blue-200 p-8 rounded-xl shadow-lg relative">
        
        <div class="mb-6">
            <a href="{{ route('landing') }}" class="flex items-center text-sm text-gray-600 hover:text-blue-800 transition duration-200 group">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1 transform group-hover:-translate-x-1 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Beranda
            </a>
        </div>

        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold text-gray-800">Buat Akun Baru</h1>
            <p class="text-gray-600 text-sm mt-2">Verifikasi NIK Anda untuk mendaftar</p>
        </div>

        @if($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded text-sm" role="alert">
                <p class="font-bold">Gagal Mendaftar</p>
                <ul class="list-disc ml-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
            @csrf
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">NIK (Nomor Induk Kependudukan)</label>
                <div class="flex gap-2">
                    <input type="text" id="nik" name="nik" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" placeholder="Masukkan 16 digit NIK" value="{{ old('nik') }}" required>
                    
                    <button type="button" onclick="prosesCekNik()" id="btn-cek" class="bg-gray-800 text-white px-4 py-2 rounded-lg hover:bg-black transition text-sm font-semibold whitespace-nowrap shadow">
                        Cek NIK
                    </button>
                </div>
                <p id="notif-nik" class="text-xs mt-1 font-semibold hidden"></p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" id="nama_lengkap" name="name" class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-100 text-gray-500 outline-none cursor-not-allowed" placeholder="Otomatis terisi setelah Cek NIK" readonly required>
            </div>

            <div id="form-lanjutan" class="hidden space-y-4 pt-2">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                    <input type="email" name="email" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" placeholder="nama@email.com" value="{{ old('email') }}" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input type="password" name="password" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" placeholder="Minimal 6 karakter" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Ulangi Password</label>
                    <input type="password" name="password_confirmation" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" placeholder="Ketik ulang password" required>
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 rounded-lg transition duration-300 shadow-md mt-6">
                    Daftar Sekarang
                </button>
            </div>
        </form>

        <div class="mt-6 text-center text-sm text-gray-700">
            Sudah punya akun? 
            <a href="{{ route('login') }}" class="text-blue-800 font-bold hover:underline">Masuk disini</a>
        </div>

    </div>

    <script>
        function prosesCekNik() {
            const nikValue = document.getElementById('nik').value;
            const btnCek = document.getElementById('btn-cek');
            const notif = document.getElementById('notif-nik');
            const namaInput = document.getElementById('nama_lengkap');
            const formLanjutan = document.getElementById('form-lanjutan');

            if (!nikValue) {
                alert('Silakan isi NIK terlebih dahulu!');
                return;
            }

            // Animasi Loading
            btnCek.innerHTML = "Memuat...";
            btnCek.disabled = true;

            // Memanggil API Controller via Fetch
            fetch(`/check-nik?nik=${nikValue}`)
                .then(res => res.json())
                .then(data => {
                    notif.classList.remove('hidden', 'text-green-700', 'text-red-600');
                    
                    if (data.status === 'success') {
                        namaInput.value = data.nama;
                        notif.innerText = "✅ NIK Ditemukan. Silakan lengkapi data Anda.";
                        notif.classList.add('text-green-700');
                        formLanjutan.classList.remove('hidden'); // Munculkan form email & password
                    } else {
                        notif.innerText = "❌ " + data.message;
                        notif.classList.add('text-red-600');
                        formLanjutan.classList.add('hidden'); // Sembunyikan form jika NIK salah
                        namaInput.value = "";
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan pada server.');
                })
                .finally(() => {
                    btnCek.innerHTML = "Cek NIK";
                    btnCek.disabled = false;
                });
        }
    </script>
</body>
</html>