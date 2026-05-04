<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPENA</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script>
        
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Outfit"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            500: '#0ea5e9', // Sky blue
                            600: '#0284c7',
                            900: '#0c4a6e',
                        },
                        accent: {
                            500: '#6366f1', // Indigo
                        }
                    },
                    animation: {
                        'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                    }
                }
            }
        }
    </script>
    <style>
        /* Pola background halus */
        .bg-pattern {
            background-color: #ffffff;
            background-image: radial-gradient(#e5e7eb 1px, transparent 1px);
            background-size: 30px 30px;
        }
    </style>
    </head>
    @include('components.loader')
    <nav class="fixed w-full z-50 top-0 transition-all duration-300 bg-white/80 backdrop-blur-md border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-brand-500 to-accent-500 text-white flex items-center justify-center shadow-lg shadow-brand-500/30">
                        <i class="fa-solid fa-bullhorn text-lg"></i>
                    </div>
                        <div>
                            <span class="block font-bold text-xl tracking-tight leading-none">
                                <span class="text-slate-900">SI</span><span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-600 via-brand-500 to-accent-500">PENA</span>
                            </span>
                           <span class="text-[10px] font-medium text-slate-500 uppercase tracking-widest">
                                Sistem Informasi
                            </span>
                            <span class="text-[10px] font-medium uppercase tracking-widest text-transparent bg-clip-text bg-gradient-to-r from-brand-600 via-brand-500 to-accent-500">
                                Pengaduan Online
                            </span>
                        </div>
                </div>

                <div class="flex items-center gap-4">
                    @auth
                        @if(Auth::user()->role == 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="group relative inline-flex items-center justify-center px-6 py-2.5 text-sm font-semibold text-white transition-all duration-200 bg-slate-900 rounded-full hover:bg-slate-800">
                                Dashboard Admin
                            </a>
                        @elseif(Auth::user()->role == 'kepala_dinas')
                            <a href="{{ route('kepala.dashboard') }}" class="group relative inline-flex items-center justify-center px-6 py-2.5 text-sm font-semibold text-white transition-all duration-200 bg-slate-900 rounded-full hover:bg-slate-800">
                                Dashboard Kepala
                            </a>
                        @else
                            <a href="{{ route('pengaduan.index') }}" class="group relative inline-flex items-center justify-center px-6 py-2.5 text-sm font-semibold text-white transition-all duration-200 bg-slate-900 rounded-full hover:bg-slate-800">
                                Dashboard Saya
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="text-slate-600 hover:text-brand-600 font-semibold px-4 py-2 transition text-sm">Masuk</a>
                        <a href="{{ route('register') }}" class="bg-gradient-to-r from-brand-600 to-accent-500 text-white px-6 py-2.5 rounded-full font-semibold text-sm hover:shadow-lg hover:shadow-brand-500/30 transition transform hover:-translate-y-0.5">
                            Daftar Akun
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <header class="pt-32 pb-20 lg:pt-48 lg:pb-32 relative overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-full bg-pattern -z-20"></div>
        <div class="absolute top-0 left-0 w-[500px] h-[500px] bg-brand-200 rounded-full mix-blend-multiply filter blur-[100px] opacity-70 animate-pulse-slow"></div>
        <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-purple-200 rounded-full mix-blend-multiply filter blur-[100px] opacity-70 animate-pulse-slow" style="animation-delay: 2s"></div>

        <div class="max-w-5xl mx-auto px-4 relative z-10 text-center">
            
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white border border-brand-100 shadow-sm mb-8 mx-auto hover:scale-105 transition-transform cursor-default">
                <span class="relative flex h-3 w-3">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
                </span>
                <span class="text-xs font-bold text-slate-600 tracking-wide uppercase">Layanan Aspirasi Warga</span>
            </div>
            
            <h1 class="text-5xl md:text-7xl lg:text-8xl font-extrabold text-slate-900 leading-[1.1] mb-8 tracking-tight">
                Suara Anda <br class="hidden md:block">
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-600 via-brand-500 to-accent-500">Kunci Perubahan.</span>
            </h1>
            
            <p class="text-lg md:text-xl text-slate-600 mb-12 leading-relaxed max-w-2xl mx-auto">
                Laporkan masalah infrastruktur, pelayanan publik, atau lingkungan di sekitar Anda. Kami hadir untuk mendengar dan menindaklanjuti secara transparan demi kemajuan bersama.
            </p>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                <a href="{{ route('login') }}" class="w-full sm:w-auto inline-flex justify-center items-center gap-3 bg-slate-900 text-white px-8 py-4 rounded-xl font-bold text-lg hover:bg-slate-800 transition hover:shadow-xl hover:-translate-y-1">
                    <i class="fa-regular fa-paper-plane"></i>
                    Buat Laporan
                </a>
                <a href="#alur" class="w-full sm:w-auto inline-flex justify-center items-center gap-3 bg-white text-slate-700 border border-slate-200 px-8 py-4 rounded-xl font-bold text-lg hover:bg-slate-50 hover:border-slate-300 transition hover:shadow-md">
                    <i class="fa-solid fa-arrow-down text-brand-500"></i>
                    Lihat Alur
                </a>
            </div>

            <div class="mt-16 pt-8 border-t border-gray-200/60 flex justify-center gap-8 text-slate-400 text-sm font-medium">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-check-circle text-green-500"></i> Mudah
                </div>
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-bolt text-yellow-500"></i> Cepat
                </div>
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-shield-halved text-brand-500"></i> Terpercaya
                </div>
            </div>
        </div>
    </header>

    <section id="alur" class="py-24 bg-white relative">
        <div class="max-w-7xl mx-auto px-4">
            <div class="text-center mb-20 max-w-3xl mx-auto">
                <span class="text-brand-600 font-bold tracking-wider uppercase text-sm">Proses Pengaduan</span>
                <h2 class="text-4xl font-extrabold text-slate-900 mt-2 mb-4">Bagaimana Sistem Bekerja?</h2>
                <p class="text-slate-500 text-lg">Ikuti tahapan sederhana ini untuk memastikan laporan Anda tersampaikan dan ditindaklanjuti dengan baik.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 relative">
                <div class="hidden md:block absolute top-12 left-[10%] right-[10%] h-[2px] bg-gradient-to-r from-brand-200 via-accent-200 to-brand-200 border-t border-dashed border-slate-300 z-0"></div>

                <div class="relative group z-10">
                    <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-xl shadow-slate-200/50 hover:shadow-2xl hover:shadow-brand-500/10 transition-all duration-300 hover:-translate-y-2 h-full">
                        <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-2xl flex items-center justify-center text-2xl mb-6 shadow-lg shadow-blue-500/30 group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-pen-nib"></i>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900 mb-3">1. Tulis Laporan</h3>
                        <p class="text-slate-500 text-sm leading-relaxed">
                            Laporkan keluhan dengan jelas, lampirkan bukti foto, dan tentukan lokasi kejadian.
                        </p>
                    </div>
                </div>

                <div class="relative group z-10">
                    <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-xl shadow-slate-200/50 hover:shadow-2xl hover:shadow-yellow-500/10 transition-all duration-300 hover:-translate-y-2 h-full">
                        <div class="w-16 h-16 bg-gradient-to-br from-amber-400 to-orange-500 text-white rounded-2xl flex items-center justify-center text-2xl mb-6 shadow-lg shadow-orange-500/30 group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-magnifying-glass-chart"></i>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900 mb-3">2. Verifikasi</h3>
                        <p class="text-slate-500 text-sm leading-relaxed">
                            Admin akan memverifikasi validitas laporan Anda sebelum diteruskan ke instansi terkait.
                        </p>
                    </div>
                </div>

                <div class="relative group z-10">
                    <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-xl shadow-slate-200/50 hover:shadow-2xl hover:shadow-purple-500/10 transition-all duration-300 hover:-translate-y-2 h-full">
                        <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-indigo-600 text-white rounded-2xl flex items-center justify-center text-2xl mb-6 shadow-lg shadow-purple-500/30 group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-list-check"></i>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900 mb-3">3. Tindak Lanjut</h3>
                        <p class="text-slate-500 text-sm leading-relaxed">
                            Petugas berwenang akan turun ke lapangan untuk menyelesaikan permasalahan.
                        </p>
                    </div>
                </div>

                <div class="relative group z-10">
                    <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-xl shadow-slate-200/50 hover:shadow-2xl hover:shadow-green-500/10 transition-all duration-300 hover:-translate-y-2 h-full">
                        <div class="w-16 h-16 bg-gradient-to-br from-emerald-400 to-green-600 text-white rounded-2xl flex items-center justify-center text-2xl mb-6 shadow-lg shadow-green-500/30 group-hover:scale-110 transition-transform">
                            <i class="fa-regular fa-circle-check"></i>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900 mb-3">4. Selesai</h3>
                        <p class="text-slate-500 text-sm leading-relaxed">
                            Laporan ditutup setelah ada bukti penyelesaian, dan Anda akan mendapat notifikasi.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-slate-900 text-white pt-20 pb-10 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <div class="flex justify-center items-center gap-3 mb-6">
                <div class="w-12 h-12 rounded-xl bg-white/10 flex items-center justify-center">
                    <i class="fa-solid fa-bullhorn text-2xl text-brand-500"></i>
                </div>
            </div>
            
            <h3 class="text-2xl font-bold mb-4">
                    <span class="text-slate-100">
                        Sistem Informasi
                    </span>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-600 via-brand-500 to-accent-500">
                        Pengaduan Online
                    </span>
                </h3>

            <p class="text-slate-400 max-w-lg mx-auto mb-10 leading-relaxed">
                Platform digital untuk membangun pelayanan publik yang lebih baik, transparan, dan terpercaya demi kemajuan bersama.
            </p>

            <div class="flex justify-center gap-6 mb-12">
                     <a href="https://www.instagram.com/dezaarl__/"
                target="_blank"
                rel="noopener noreferrer"
                class="w-10 h-10 rounded-full bg-white/5 hover:bg-brand-600 hover:text-white flex items-center justify-center transition text-slate-400">
                    <i class="fa-brands fa-instagram"></i>
                </a>

                    <a href="https://www.instagram.com/fortunahana/"
                target="_blank"
                rel="noopener noreferrer"
                class="w-10 h-10 rounded-full bg-white/5 hover:bg-brand-600 hover:text-white flex items-center justify-center transition text-slate-400">
                    <i class="fa-brands fa-instagram"></i>
                </a>
            </div>

            <div class="border-t border-slate-800 pt-8 text-sm text-slate-500">
                &copy; {{ date('Y') }} Deza & Hana. Tugas Akhir RPL. | <a href="#" class="hover:text-white transition">Privacy Policy</a>
            </div>
        </div>
    </footer>

</body>
</html>