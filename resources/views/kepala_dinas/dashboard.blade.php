<!DOCTYPE html>
<html lang="id">
<head>
    <title>Monitoring Kepala Dinas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-gray-50 text-gray-800">
    @include('components.loader')

    <div class="max-w-7xl mx-auto p-8">
        
        <div class="flex flex-col md:flex-row justify-between items-center mb-10 gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Dashboard Kepala Dinas</h1>
                <p class="text-gray-500">Pantauan Kinerja Penanganan Pengaduan Masyarakat</p>
            </div>
            <div class="flex gap-4">
                <button onclick="window.print()" class="bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded shadow-sm hover:bg-gray-50 font-medium flex items-center gap-2">
                    🖨️ Cetak
                </button>
               
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="bg-red-600 text-white px-4 py-2 rounded shadow hover:bg-red-700 font-medium">Logout</button>
                </form>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-6 mb-10">
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">Total Masuk</p>
                <p class="text-3xl font-extrabold text-gray-800 mt-2">{{ $total }}</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-l-4 border-gray-200 border-l-orange-400">
                <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">Menunggu</p>
                <p class="text-3xl font-extrabold text-orange-500 mt-2">{{ $pending }}</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-l-4 border-gray-200 border-l-blue-400">
                <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">Diproses</p>
                <p class="text-3xl font-extrabold text-blue-500 mt-2">{{ $proses }}</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-l-4 border-gray-200 border-l-green-400">
                <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">Selesai</p>
                <p class="text-3xl font-extrabold text-green-600 mt-2">{{ $selesai }}</p>
            </div>
            <div class="bg-white p-6 rounded-xl shadow-sm border border-l-4 border-gray-200 border-l-red-500">
                <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">Ditolak</p>
                <p class="text-3xl font-extrabold text-red-600 mt-2">{{ $ditolak }}</p>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex justify-between items-center">
                <h2 class="font-bold text-gray-700">Laporan Terbaru (Realtime)</h2>
                <span class="text-xs bg-blue-100 text-blue-800 py-1 px-3 rounded-full font-bold">Live Data</span>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Pelapor</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Perihal</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($laporanTerbaru as $item)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($item->tgl_pengaduan)->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                {{ $item->user->name }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600 truncate max-w-xs">
                                {{ $item->judul_laporan }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($item->status == '0')
                                    <span class="px-2 py-1 text-xs font-bold rounded-full bg-orange-100 text-orange-800">Menunggu</span>
                                @elseif($item->status == 'proses')
                                    <span class="px-2 py-1 text-xs font-bold rounded-full bg-blue-100 text-blue-800">Proses</span>
                                @elseif($item->status == 'selesai')
                                    <span class="px-2 py-1 text-xs font-bold rounded-full bg-green-100 text-green-800">Selesai</span>
                                @elseif($item->status == 'ditolak')
                                    <span class="px-2 py-1 text-xs font-bold rounded-full bg-red-100 text-red-800">❌ Ditolak</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500 truncate max-w-xs">
                                @if($item->status == 'ditolak')
                                    <span class="text-red-500 italic">"{{ Str::limit($item->tanggapan, 20) }}"</span>
                                @elseif($item->status == 'selesai')
                                    <span class="text-green-600">✓ Tuntas</span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            @if($laporanTerbaru->isEmpty())
                <div class="p-6 text-center text-gray-400">Belum ada data laporan.</div>
            @endif
        </div>
    </div>

</body>
</html>