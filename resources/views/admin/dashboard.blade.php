<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin Dinas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .tab-active { border-bottom: 3px solid #2563eb; color: #2563eb; font-weight: bold; background-color: #eff6ff; }
        .tab-inactive { color: #6b7280; border-bottom: 3px solid transparent; }
        .tab-inactive:hover { color: #374151; background-color: #f9fafb; }
    </style>
</head>
<body class="bg-gray-100 text-gray-800 font-sans">
    @include('components.loader')

    <div class="max-w-7xl mx-auto p-6">
        
        <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Dashboard Admin</h1>
                <p class="text-gray-500 text-sm">Kelola laporan masyarakat dengan mudah.</p>
            </div>

            <form action="{{ route('admin.dashboard') }}" method="GET" class="flex w-full md:w-1/3">
                <input type="text" name="search" value="{{ request('search') }}" class="w-full border border-gray-300 rounded-l-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 outline-none" placeholder="Cari nama, judul, atau isi...">
                <button type="submit" class="bg-blue-600 text-white px-5 rounded-r-lg hover:bg-blue-700 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </button>
            </form>

            <div class="flex items-center gap-3">
              
                
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-bold shadow hover:bg-red-700 transition">Logout</button>
                </form>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-t-xl shadow-sm border-b border-gray-200 flex overflow-x-auto">
            <button onclick="switchTab('pending')" id="btn-pending" class="tab-active flex-1 py-4 px-6 text-center transition duration-200 whitespace-nowrap">
                 Baru Masuk <span class="ml-2 bg-red-100 text-red-600 px-2 py-0.5 rounded-full text-xs font-bold">{{ $pending->count() }}</span>
            </button>
            <button onclick="switchTab('proses')" id="btn-proses" class="tab-inactive flex-1 py-4 px-6 text-center transition duration-200 whitespace-nowrap">
                 Sedang Proses <span class="ml-2 bg-blue-100 text-blue-600 px-2 py-0.5 rounded-full text-xs font-bold">{{ $proses->count() }}</span>
            </button>
            <button onclick="switchTab('selesai')" id="btn-selesai" class="tab-inactive flex-1 py-4 px-6 text-center transition duration-200 whitespace-nowrap">
                 Selesai <span class="ml-2 bg-green-100 text-green-600 px-2 py-0.5 rounded-full text-xs font-bold">{{ $selesai->count() }}</span>
            </button>
            <button onclick="switchTab('ditolak')" id="btn-ditolak" class="tab-inactive flex-1 py-4 px-6 text-center transition duration-200 whitespace-nowrap">
                 Ditolak <span class="ml-2 bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full text-xs font-bold">{{ $ditolak->count() }}</span>
            </button>
        </div>

        <div class="bg-white rounded-b-xl shadow-lg overflow-hidden min-h-[400px]">
            
            <div id="content-pending" class="p-0 block">
                @include('admin.partials.table', ['data' => $pending, 'status' => 'pending'])
            </div>

            <div id="content-proses" class="p-0 hidden">
                @include('admin.partials.table', ['data' => $proses, 'status' => 'proses'])
            </div>

            <div id="content-selesai" class="p-0 hidden">
                @include('admin.partials.table', ['data' => $selesai, 'status' => 'selesai'])
            </div>

            <div id="content-ditolak" class="p-0 hidden">
                @include('admin.partials.table', ['data' => $ditolak, 'status' => 'ditolak'])
            </div>

        </div>

    </div>

    <script>
        function switchTab(status) {
            // 1. Sembunyikan semua konten
            document.getElementById('content-pending').classList.add('hidden');
            document.getElementById('content-proses').classList.add('hidden');
            document.getElementById('content-selesai').classList.add('hidden');
            document.getElementById('content-ditolak').classList.add('hidden');

            // 2. Reset semua tombol jadi inactive
            const buttons = ['btn-pending', 'btn-proses', 'btn-selesai', 'btn-ditolak'];
            buttons.forEach(id => {
                document.getElementById(id).classList.remove('tab-active');
                document.getElementById(id).classList.add('tab-inactive');
            });

            // 3. Tampilkan konten yang dipilih
            document.getElementById('content-' + status).classList.remove('hidden');

            // 4. Aktifkan tombol yang dipilih
            const btn = document.getElementById('btn-' + status);
            btn.classList.remove('tab-inactive');
            btn.classList.add('tab-active');
        }
    </script>

</body>
</html>