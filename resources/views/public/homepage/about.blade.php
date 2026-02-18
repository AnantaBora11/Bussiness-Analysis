<section id="about" class="py-24 bg-surface text-primary">
    <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row-reverse items-center gap-16">
            <div class="w-full md:w-1/2">
                <div class="relative">
                    <div class="absolute -inset-4 bg-secondary/20 rounded-full blur-xl"></div>
                    <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=2071&auto=format&fit=crop" alt="Team" class="scroll-grayscale relative rounded-[2rem] shadow-2xl grayscale transition-all duration-1000 object-cover z-10">
                </div>
            </div>
            <div class="w-full md:w-1/2">
                <h2 class="text-4xl md:text-6xl font-serif font-bold mb-8 text-primary">{{ $about['title'] ?? 'Tentang' }} <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-secondary">{{ $about['title_highlight'] ?? 'Tim Kami' }}</span></h2>
                <div class="h-1 w-20 bg-accent mb-8"></div>
                <p class="text-primary/70 text-lg mb-8 leading-relaxed">
                    {{ $about['paragraph1'] ?? 'Kami adalah sekelompok ilmuwan data dan analis bisnis yang berdedikasi.' }}
                </p>
                <p class="text-primary/70 mb-10 leading-relaxed font-light">
                    {{ $about['paragraph2'] ?? 'Didirikan pada tahun 2024, misi kami adalah memberikan wawasan yang mudah diakses.' }}
                </p>
                <a href="#" class="group inline-flex items-center text-primary font-bold text-lg hover:text-secondary transition-colors">
                    <span class="border-b-2 border-accent group-hover:border-secondary transition-colors pb-1">Pelajari lebih lanjut</span>
                    <svg class="w-5 h-5 ml-3 transform group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</section>

