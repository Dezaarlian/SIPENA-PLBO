<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Laporan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-[#f4f4f5] p-6 min-h-screen">
    @include('components.loader')

    <div class="max-w-6xl mx-auto">
        <a href="{{ route('admin.dashboard') }}" class="text-sm text-gray-500 hover:text-gray-800 mb-6 inline-block font-semibold">&larr; Kembali ke Dashboard</a>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
            
            <!-- KOLOM KIRI: Detail Laporan -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="bg-[#2563eb] px-6 py-4">
                    <h2 class="text-white font-bold text-lg">Detail Laporan Masyarakat</h2>
                </div>
                <div class="p-6 space-y-6">
                    <div>
                        <label class="text-xs text-gray-500 uppercase font-bold tracking-wider">Pelapor</label>
                        <p class="text-gray-800 font-bold text-base mt-1">{{ $pengaduan->user->name }}</p>
                        <p class="text-xs text-gray-400 font-medium">{{ \Carbon\Carbon::parse($pengaduan->tgl_pengaduan)->format('d F Y') }}</p>
                    </div>
                    
                    <div>
                        <label class="text-xs text-gray-500 uppercase font-bold tracking-wider">Judul & Isi</label>
                        <h3 class="text-lg font-bold text-[#2563eb] mt-1">{{ $pengaduan->judul_laporan }}</h3>
                        <div class="bg-gray-50 p-4 rounded-md border border-gray-100 mt-2 text-gray-700 text-sm leading-relaxed">
                            {{ $pengaduan->isi_laporan }}
                        </div>
                    </div>

                    <!-- FOTO BUKTI PELAPOR (SUDAH DIPERBAIKI) -->
                    <div>
                        <label class="text-xs text-gray-500 uppercase font-bold tracking-wider">Foto Bukti Pelapor</label>
                        <div class="mt-2 bg-gray-50 border border-gray-200 rounded-lg p-2 min-h-[150px] flex items-center justify-center shadow-sm">
                            @if($pengaduan->foto)
                                <img src="{{ asset('storage/' . $pengaduan->foto) }}" alt="Bukti Foto Pelapor" class="w-full max-h-[300px] object-contain rounded">
                            @else
                                <div class="text-center">
                                    <svg class="w-8 h-8 text-gray-300 mx-auto mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    <p class="text-sm text-gray-400 italic">Tidak ada foto dilampirkan.</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div>
                        <label class="text-xs text-gray-500 uppercase font-bold tracking-wider">Lokasi Kejadian</label>
                        @if($pengaduan->latitude && $pengaduan->longitude)
                            <div id="map-admin" style="height: 250px; width: 100%; border-radius: 0.5rem; margin-top: 8px;" class="border shadow-sm"></div>
                            <a href="https://www.google.com/maps/search/?api=1&query={{ $pengaduan->latitude }},{{ $pengaduan->longitude }}" target="_blank" class="text-xs text-[#2563eb] hover:underline mt-2 flex items-center gap-1 font-semibold">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                </svg>
                                Buka di Google Maps
                            </a>
                        @else
                            <div class="bg-gray-50 p-4 rounded-md border border-gray-100 mt-2 text-gray-500 text-sm italic">
                                Pelapor tidak menyertakan lokasi peta.
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- KOLOM KANAN: Tindak Lanjut -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <div class="bg-[#16a34a] px-6 py-4">
                    <h2 class="text-white font-bold text-lg">Tindak Lanjut Dinas (Admin)</h2>
                </div>
                
                <form action="{{ route('admin.pengaduan.update', $pengaduan->id) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-bold text-[#0f172a] mb-2">Verifikasi Laporan</label>
                        <select name="status" id="status" class="w-full border border-gray-300 p-2.5 rounded-md focus:ring-2 focus:ring-green-500 outline-none transition text-sm font-semibold text-gray-700" onchange="cekStatus()">
                            <option value="0" {{ $pengaduan->status == '0' ? 'selected' : '' }} disabled>Pilih Aksi...</option>
                            <option value="proses" {{ $pengaduan->status == 'proses' ? 'selected' : '' }} class="text-blue-600 font-bold">✅ Terima & Proses (Valid)</option>
                            <option value="selesai" {{ $pengaduan->status == 'selesai' ? 'selected' : '' }} class="text-green-600 font-bold">🏁 Selesai Dikerjakan</option>
                            <option value="ditolak" {{ $pengaduan->status == 'ditolak' ? 'selected' : '' }} class="text-red-600 font-bold">❌ Tolak Laporan (Tidak Valid/Spam)</option>
                        </select>
                    </div>

                    <div>
                        <label id="label-pesan" class="block text-sm font-bold text-[#0f172a] mb-2">Pesan Tanggapan (Untuk Masyarakat)</label>
                        <textarea name="tanggapan" rows="4" class="w-full border border-gray-300 p-3 rounded-md focus:ring-2 focus:ring-green-500 outline-none transition text-sm" placeholder="Tulis tanggapan atau alasan penolakan..." required>{{ $pengaduan->tanggapan }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-[#0f172a] mb-2">Upload Bukti Pengerjaan (Foto)</label>
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:bg-gray-50 cursor-pointer relative transition min-h-[120px] flex flex-col items-center justify-center">
                            <input type="file" name="foto_tanggapan" class="w-full h-full opacity-0 absolute top-0 left-0 cursor-pointer z-10" onchange="previewAdmin(event)">
                            
                            <div id="admin-placeholder" class="{{ $pengaduan->foto_tanggapan ? 'hidden' : '' }} relative z-0">
                                <svg class="w-8 h-8 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                <span class="text-sm font-medium text-gray-500">Klik atau seret untuk upload foto bukti</span>
                            </div>
                            
                            <img id="admin-preview" class="hidden mt-2 max-h-[200px] w-full object-contain rounded shadow-sm relative z-0" />
                            
                            @if($pengaduan->foto_tanggapan)
                                <img id="old-preview" src="{{ asset('storage/' . $pengaduan->foto_tanggapan) }}" class="max-h-[200px] w-full object-contain rounded shadow-sm mt-2 relative z-0">
                            @endif
                        </div>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full bg-[#16a34a] hover:bg-green-700 text-white font-bold py-3.5 rounded-md shadow-md transition transform hover:-translate-y-0.5">
                            Simpan Keputusan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Script Preview Gambar Admin
        function previewAdmin(event) {
            const reader = new FileReader();
            reader.onload = function(){
                const output = document.getElementById('admin-preview');
                const oldOutput = document.getElementById('old-preview');
                const placeholder = document.getElementById('admin-placeholder');

                output.src = reader.result;
                output.classList.remove('hidden');
                
                if(placeholder) placeholder.classList.add('hidden');
                if(oldOutput) oldOutput.classList.add('hidden'); 
            };
            reader.readAsDataURL(event.target.files[0]);
        }

        // Script Ubah Label saat Ditolak
        function cekStatus() {
            let status = document.getElementById('status').value;
            let label = document.getElementById('label-pesan');
            
            if(status === 'ditolak') {
                label.innerText = "Alasan Penolakan (Wajib Diisi)";
                label.classList.add('text-red-600');
                label.classList.remove('text-[#0f172a]');
            } else {
                label.innerText = "Pesan Tanggapan (Untuk Masyarakat)";
                label.classList.remove('text-red-600');
                label.classList.add('text-[#0f172a]');
            }
        }
        
        window.onload = function() {
            cekStatus();
        };
    </script>

    @if($pengaduan->latitude && $pengaduan->longitude)
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // Ambil data koordinat dari database
        var lat = {{ $pengaduan->latitude }};
        var lng = {{ $pengaduan->longitude }};

        // Inisialisasi Peta
        var mapAdmin = L.map('map-admin').setView([lat, lng], 15);

        // Tambahkan Tile Layer (Gambar Peta)
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(mapAdmin);

        // Tambahkan Marker Merah
        L.marker([lat, lng]).addTo(mapAdmin)
            .bindPopup("<b>Lokasi Laporan</b><br>Titik kejadian.").openPopup();
    </script>
    @endif
</body>
</html>