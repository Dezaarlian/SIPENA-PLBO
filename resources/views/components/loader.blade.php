<div id="loader-wrapper" class="fixed inset-0 z-[99999] bg-white flex flex-col items-center justify-center transition-opacity duration-500">
    
    <img src="{{ asset('img/loading.jpg') }}" alt="Loading..." class="w-24 h-24 animate-bounce mb-4">
    
    <p class="text-gray-500 font-bold text-sm tracking-widest animate-pulse">MEMUAT...</p>
</div>

<script>
    window.addEventListener('load', function() {
        const loader = document.getElementById('loader-wrapper');
        
        // Efek Fade Out
        loader.classList.add('opacity-0');
        
        // Hilangkan dari layar setelah transisi selesai (0.5 detik)
        setTimeout(() => {
            loader.style.display = 'none';
        }, 500);
    });
</script>