<section id="home" class="relative h-screen flex items-center justify-center overflow-hidden bg-primary text-white">
    <!-- Background Image with Overlay -->
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?q=80&w=2074&auto=format&fit=crop" alt="Nature Background" class="w-full h-full object-cover opacity-40">
        <div class="absolute inset-0 bg-gradient-to-b from-primary/60 to-primary"></div>
    </div>

    <!-- Content -->
    <div class="relative z-10 text-center px-4 max-w-5xl mx-auto">
        <h1 class="text-5xl md:text-8xl font-serif font-bold mb-6 tracking-tight leading-tight animate-fade-in-up drop-shadow-lg">
            {{ $hero['title'] ?? 'Identifikasi Potensi Bisnis Anda' }} <br><span class="text-accent italic">{{ $hero['title_highlight'] ?? 'Secara Akurat' }}</span>
        </h1>
        <p class="text-xl md:text-2xl text-surface/90 mb-10 font-light max-w-2xl mx-auto animate-fade-in-up delay-100 font-sans">
            {{ $hero['subtitle'] ?? 'Sistem Pakar canggih untuk analisis bisnis yang presisi dan identifikasi produk.' }}
        </p>
        <div class="flex flex-col md:flex-row gap-6 justify-center items-center animate-fade-in-up delay-200">
            <a href="{{ url('/analysis') }}" class="group relative inline-flex items-center justify-center px-10 py-5 text-lg font-bold tracking-wide text-primary bg-accent rounded-full overflow-hidden transition-all duration-300 hover:scale-105 shadow-xl hover:shadow-accent/50">
                <span class="relative z-10 font-serif">Mulai Analisis</span>
                <div class="absolute inset-0 h-full w-full scale-0 rounded-full transition-all duration-300 group-hover:scale-110 group-hover:bg-white/30"></div>
            </a>
            <a href="#about" class="px-8 py-5 text-lg font-medium text-surface border border-surface/30 rounded-full hover:bg-surface/10 transition-all">
                Pelajari Lebih Lanjut
            </a>
        </div>
    </div>

    <!-- Scroll Indicator -->
    <div class="absolute bottom-2 left-1/2 transform -translate-x-1/2 animate-bounce flex flex-col items-center gap-2">
        <span class="text-xs text-accent uppercase tracking-widest font-bold">Gulir</span>
        <div class="w-px h-12 bg-gradient-to-b from-accent to-transparent"></div>
    </div>
</section>

