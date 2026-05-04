<div class="overflow-x-auto">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Tgl & Pelapor</th>
                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Isi Laporan</th>
                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Status</th>
                <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($data as $item)
            <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4 whitespace-nowrap">
                    <p class="font-bold text-gray-800">{{ $item->user->name }}</p>
                    <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($item->tgl_pengaduan)->format('d/m/Y') }}</p>
                </td>
                <td class="px-6 py-4">
                    <p class="font-bold text-blue-600 text-sm mb-1">{{ Str::limit($item->judul_laporan, 30) }}</p>
                    <p class="text-sm text-gray-600 truncate max-w-xs">{{ Str::limit($item->isi_laporan, 50) }}</p>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    @if($item->status == '0')
                        <span class="px-2 py-1 text-xs font-bold rounded-full bg-red-100 text-red-800 animate-pulse">Pending</span>
                    @elseif($item->status == 'proses')
                        <span class="px-2 py-1 text-xs font-bold rounded-full bg-blue-100 text-blue-800">Proses</span>
                    @elseif($item->status == 'selesai')
                        <span class="px-2 py-1 text-xs font-bold rounded-full bg-green-100 text-green-800">Selesai</span>
                    @elseif($item->status == 'ditolak')
                        <span class="px-2 py-1 text-xs font-bold rounded-full bg-gray-200 text-gray-800">❌ Ditolak</span>
                    @endif
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                    <a href="{{ route('admin.pengaduan.edit', $item->id) }}" class="text-white bg-blue-600 hover:bg-blue-700 px-3 py-1.5 rounded-lg shadow text-xs font-bold transition">
                        @if($item->status == '0')
                            Verifikasi
                        @else
                            Detail / Update
                        @endif
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-6 py-10 text-center text-gray-400">
                    <div class="flex flex-col items-center">
                        <svg class="w-10 h-10 mb-2 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <p>Tidak ada data laporan {{ $status }}.</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>