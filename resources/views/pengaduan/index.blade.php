<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan Pengaduan Masyarakat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 text-gray-800 antialiased">
    @include('components.loader')

    <div class="max-w-5xl mx-auto p-6">
        
        <div class="flex flex-col md:flex-row justify-between items-center mb-8 mt-6 gap-4">
            <div>
                <h1 class="text-3xl font-bold text-blue-600">Layanan Aspirasi</h1>
                <p class="text-gray-500 mt-1">
                    Halo, <span class="font-bold text-gray-800">{{ Auth::user()->name }}</span>!
                </p>
            </div>
            
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-6 rounded-lg shadow transition duration-300 flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    Logout
                </button>
            </form>
        </div>

        @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm" role="alert">
            <p class="font-bold">Berhasil!</p>
            <p>{{ session('success') }}</p>
        </div>
        @endif

        <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-10">
            <div class="bg-blue-600 p-4">
                <h2 class="text-white text-lg font-semibold flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Buat Laporan Baru
                </h2>
            </div>
            
            <div class="p-6">
                <form action="{{ route('pengaduan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Judul Laporan</label>
                        <input type="text" name="judul_laporan" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" placeholder="Contoh: Jalan rusak di Desa A..." required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Isi Laporan Lengkap</label>
                        <textarea name="isi_laporan" rows="4" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition" placeholder="Jelaskan detail kejadian, lokasi, dan waktu..." required></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Bukti Foto</label>
                        
                        <div class="relative w-full h-48 border-2 border-dashed border-gray-300 rounded-lg bg-gray-50 hover:bg-gray-100 transition flex justify-center items-center cursor-pointer group overflow-hidden">
                            
                            <input type="file" name="foto" id="file-upload" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-20" accept="image/*" onchange="previewUser(event)" required>
                            
                            <div id="user-placeholder" class="text-center p-4 z-10 transition group-hover:scale-105">
                                <svg class="w-10 h-10 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                <p class="text-sm text-gray-500 font-semibold">Klik atau Seret Foto ke sini</p>
                                <p class="text-xs text-gray-400 mt-1">Format: JPG, PNG (Max 2MB)</p>
                            </div>

                            <img id="user-preview" class="hidden absolute inset-0 w-full h-full object-cover z-10" />
                        </div>
                    </div>

                    <!-- BAGIAN LOKASI KEJADIAN (YANG DIPERBAIKI) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Lokasi Kejadian (Klik Peta)</label>
                        
                        <!-- Input tersembunyi untuk menyimpan koordinat -->
                        <input type="hidden" name="latitude" id="latitude" required>
                        <input type="hidden" name="longitude" id="longitude" required>
                        
                        <!-- Peta Leaflet -->
                        <div id="map" class="border border-gray-300 shadow-sm rounded-lg" style="height: 300px; width: 100%;"></div>
                        
                        <p class="text-xs text-gray-500 mt-2">*Pastikan GPS aktif. Klik pada peta untuk menyesuaikan titik lokasi.</p>

                        <!-- Menampilkan pesan error jika pengguna lupa mengklik peta -->
                        @error('latitude')
                            <p class="text-red-500 text-xs font-bold mt-1">Titik lokasi pada peta wajib dipilih!</p>
                        @enderror
                    </div>

                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition duration-300 ease-in-out transform hover:scale-[1.02] shadow-md">
                        Kirim Laporan
                    </button>
                </form>
            </div>
        </div>

        <h3 class="text-xl font-bold text-gray-700 mb-4 border-l-4 border-blue-600 pl-3">Riwayat Laporan & Tanggapan</h3>
        
        <div class="bg-white rounded-xl shadow overflow-hidden mb-10">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-800 text-white">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider w-1/2">Detail Laporan Anda</th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider w-1/2">Respon Dinas Terkait</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($data as $aduan)
                        <tr class="hover:bg-gray-50 transition border-b">
                            <td class="px-6 py-6 align-top">
                                <div class="flex flex-col sm:flex-row gap-4">
                                    <div class="flex-shrink-0">
                                        @if($aduan->foto)
                                            <img class="h-24 w-24 rounded-lg object-cover shadow border" src="{{ asset('storage/' . $aduan->foto) }}" alt="Bukti">
                                        @else
                                            <div class="h-24 w-24 rounded-lg bg-gray-200 flex items-center justify-center text-xs text-gray-400">No Image</div>
                                        @endif
                                    </div>
                                    
                                    <div>
                                        <div class="text-xs text-gray-400 font-semibold mb-1">
                                            {{ \Carbon\Carbon::parse($aduan->tgl_pengaduan)->format('d F Y') }}
                                        </div>
                                        <h4 class="text-lg font-bold text-gray-800 leading-tight mb-2">{{ $aduan->judul_laporan }}</h4>
                                        <p class="text-sm text-gray-600 mb-3">{{ $aduan->isi_laporan }}</p>
                                        
                                        @if($aduan->status == '0')
                                            <span class="px-3 py-1 text-xs font-bold rounded-full bg-red-100 text-red-600 border border-red-200 animate-pulse">⏳ Menunggu Verifikasi</span>
                                        @elseif($aduan->status == 'proses')
                                            <span class="px-3 py-1 text-xs font-bold rounded-full bg-blue-100 text-blue-700 border border-blue-200">Sedang Diproses</span>
                                        @elseif($aduan->status == 'selesai')
                                            <span class="px-3 py-1 text-xs font-bold rounded-full bg-green-100 text-green-700 border border-green-200">✅ Selesai</span>
                                        @elseif($aduan->status == 'ditolak')
                                            <span class="px-3 py-1 text-xs font-bold rounded-full bg-gray-200 text-gray-700 border border-gray-300">❌ Ditolak</span>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-6 align-top bg-gray-50 border-l border-gray-100">
                               @if($aduan->tanggapan)
                                <div class="relative">
                                    <div class="absolute left-0 top-0 bottom-0 w-1 {{ $aduan->status == 'ditolak' ? 'bg-red-500' : 'bg-blue-300' }} rounded-full"></div>
            
                                      <div class="pl-4">
                                        <p class="text-xs font-bold {{ $aduan->status == 'ditolak' ? 'text-red-600' : 'text-blue-600' }} uppercase mb-2">
                                        {{ $aduan->status == 'ditolak' ? 'Alasan Penolakan:' : 'Respon Dinas:' }}
                                        </p>
                                        <p class="text-sm text-gray-800 italic mb-4">"{{ $aduan->tanggapan }}"</p>
                
                                        @if($aduan->foto_tanggapan)
                                            <div class="mt-2">
                                                <p class="text-xs text-gray-500 mb-1">Bukti Penanganan:</p>
                                                <img src="{{ asset('storage/' . $aduan->foto_tanggapan) }}" class="h-32 w-auto rounded-lg border shadow-sm">
                                            </div>
                                        @endif
                                      </div>
                                </div>
                                @else
                                    <div class="flex items-center text-gray-400 italic text-sm h-full">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        Belum ada tanggapan dari dinas.
                                    </div>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            @if($data->isEmpty())
                <div class="p-10 text-center flex flex-col items-center justify-center">
                    <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <p class="text-gray-500 text-lg">Belum ada riwayat laporan.</p>
                </div>
            @endif
        </div>

        <div class="mt-10 text-center text-xs text-gray-400">
            &copy; {{ date('Y') }} Sistem Pengaduan Masyarakat.
        </div>
    </div>

    <!-- SCRIPT WAJIB DI BAWAH -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // --- 1. SCRIPT PREVIEW IMAGE (USER STYLE) ---
        function previewUser(event) {
            const input = event.target;
            const reader = new FileReader();
            
            reader.onload = function(){
                const preview = document.getElementById('user-preview');
                const placeholder = document.getElementById('user-placeholder');

                preview.src = reader.result;
                preview.classList.remove('hidden');
                
                if(placeholder) placeholder.classList.add('hidden');
            };

            if (input.files && input.files[0]) {
                reader.readAsDataURL(input.files[0]);
            }
        }

        // --- 2. SCRIPT MAPS (LEAFLET) ---
        var map = L.map('map').setView([-6.2088, 106.8456], 13); // Default Jakarta

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        var marker;

        // Fungsi saat peta diklik
        function onMapClick(e) {
            var lat = e.latlng.lat;
            var lng = e.latlng.lng;

            if (marker) {
                marker.setLatLng(e.latlng);
            } else {
                marker = L.marker(e.latlng).addTo(map);
            }

            // Masukkan angka ke input hidden
            document.getElementById('latitude').value = lat;
            document.getElementById('longitude').value = lng;
        }

        map.on('click', onMapClick);

        // Geolocation (GPS) Auto-detect
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                var lat = position.coords.latitude;
                var lng = position.coords.longitude;
                
                map.setView([lat, lng], 16);
                
                if (marker) {
                    marker.setLatLng([lat, lng]);
                } else {
                    marker = L.marker([lat, lng]).addTo(map);
                }
                
                // Masukkan angka ke input hidden secara otomatis
                document.getElementById('latitude').value = lat;
                document.getElementById('longitude').value = lng;
            }, function(error) {
                console.log("GPS Error: " + error.message);
            });
        }
    </script>

</body>
</html>