<section id="features" class="py-24 bg-surface text-primary relative overflow-hidden">
    <!-- Decorative Elements -->
    <div class="absolute top-1/2 left-0 w-[600px] h-[600px] bg-secondary/20 rounded-full blur-[100px] -translate-x-1/2 -translate-y-1/2 pointer-events-none"></div>
    <div class="absolute bottom-0 right-0 w-[600px] h-[600px] bg-accent/20 rounded-full blur-[100px] translate-x-1/3 translate-y-1/3 pointer-events-none"></div>

    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center mb-24">
            <h2 class="text-4xl md:text-6xl font-serif font-bold mb-6 text-primary">Kenapa Memilih Kami?</h2>
            <div class="w-24 h-1 bg-secondary mx-auto mb-6 rounded-full"></div>
            <p class="text-primary/70 max-w-2xl mx-auto text-lg font-light">
                Fitur andalan yang dirancang untuk membantu Anda memahami lanskap bisnis Anda dengan presisi.
            </p>
        </div>

        <div class="relative max-w-7xl mx-auto">
            <!-- Vertical Connector Line (Desktop Only) -->
            <!-- Vertical Connector Line (Desktop Only) -->
            <!-- Vertical Connector Line (Desktop Only) -->
            <div class="absolute left-6 md:left-1/2 top-0 bottom-0 w-1.5 bg-gradient-to-b from-transparent via-accent/50 to-transparent -translate-x-1/2 block rounded-full" id="timeline-base">
                <!-- Progress Line -->
                <div id="timeline-progress" class="absolute top-0 left-0 w-full bg-primary transition-all duration-100 ease-linear h-0 rounded-full"></div>
            </div>

            <!-- Feature 1: Analisis Sistem Pakar (Right Image) -->
            <div class="flex flex-col md:flex-row items-center gap-8 md:gap-24 mb-0 relative group">
                <!-- Center Node -->
                <!-- Center Node (Icon) -->
                <div class="timeline-node absolute left-6 md:left-1/2 top-9 md:top-1/2 -translate-x-1/2 md:-translate-y-1/2 h-12 w-12 bg-surface border-4 border-accent rounded-full z-10 flex items-center justify-center shadow-[0_0_20px_rgba(var(--accent),0.5)] transition-all duration-500">
                    <svg class="w-6 h-6 text-secondary transition-colors duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                </div>

                <!-- Text Content (Left) -->
                <div class="w-full md:w-1/2 text-left md:text-right pl-20 md:pl-0 md:pr-12 order-1">
                    <!-- Mobile Image (Below Icon) -->
                    <div class="block md:hidden relative mb-0 transition-transform duration-500 feature-image">
                        <img src="{{ asset('image/feature/analisis-sistem-pakar.png') }}" alt="Expert Analysis" class="w-full h-56 object-contain">
                    </div>
                    <h3 class="text-2xl md:text-3xl font-serif font-bold mb-2 md:mb-6 text-primary mt-0">Analisis Sistem Pakar</h3>
                    <p class="text-primary/70 leading-relaxed text-lg mb-8">
                        Menggunakan basis pengetahuan pakar untuk mengidentifikasi karakteristik produk dengan akurasi terpercaya. Sistem kami menggabungkan algoritma cerdas yang mampu memetakan potensi bisnis Anda secara mendalam, memastikan setiap keputusan didasarkan pada data yang valid dan teruji.
                    </p>
                    <ul class="text-primary/60 text-sm space-y-2 block md:inline-block text-left md:text-right">
                        <li class="flex items-center justify-start md:justify-end gap-2">
                            <span>Akurasi Tinggi</span>
                            <svg class="w-5 h-5 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </li>
                        <li class="flex items-center justify-start md:justify-end gap-2">
                            <span>Algoritma Cerdas</span>
                             <svg class="w-5 h-5 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </li>
                    </ul>
                </div>

                <!-- Image (Right) -->
                <div class="hidden md:block w-full md:w-1/2 pl-8 md:pl-12 order-2">
                    <div class="relative transition-transform duration-500 feature-image">
                        <img src="{{ asset('image/feature/analisis-sistem-pakar.png') }}" alt="Expert Analysis" class="w-full h-80 md:h-[500px] object-contain">
                    </div>
                </div>
            </div>

            <!-- Feature 2: Hasil Instan (Left Image) -->
            <div class="flex flex-col md:flex-row items-center gap-8 md:gap-24 mb-0 relative group">
                <!-- Center Node -->
                <!-- Center Node -->
                <!-- Center Node (Icon) -->
                <div class="timeline-node absolute left-6 md:left-1/2 top-9 md:top-1/2 -translate-x-1/2 md:-translate-y-1/2 h-12 w-12 bg-surface border-4 border-accent rounded-full z-10 flex items-center justify-center shadow-[0_0_20px_rgba(var(--accent),0.5)] transition-all duration-500">
                     <svg class="w-6 h-6 text-secondary transition-colors duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>

                <!-- Image (Left) -->
                <div class="hidden md:block w-full md:w-1/2 pl-8 md:pl-0 md:pr-12 order-1">
                    <div class="relative transition-transform duration-500 feature-image">
                        <img src="{{ asset('image/feature/hasil-instant.png') }}" alt="Instant Results" class="w-full h-80 md:h-[500px] object-contain">
                    </div>
                </div>

                <!-- Text Content (Right) -->
                <!-- Text Content (Right) -->
                <div class="w-full md:w-1/2 text-left pl-20 md:pl-12 order-2">
                    <!-- Mobile Image (Below Icon) -->
                    <div class="block md:hidden relative mb-0 transition-transform duration-500 feature-image">
                        <img src="{{ asset('image/feature/hasil-instant.png') }}" alt="Instant Results" class="w-full h-56 object-contain">
                    </div>
                    <h3 class="text-2xl md:text-3xl font-serif font-bold mb-2 md:mb-6 text-primary mt-0">Hasil Instan</h3>
                    <p class="text-primary/70 leading-relaxed text-lg mb-8">
                        Dapatkan laporan terperinci segera setelah menyelesaikan proses identifikasi. Mesin pemroses real-time kami menghilangkan waktu tunggu, menyajikan visualisasi data dan rekomendasi strategis dalam hitungan detik untuk tindak lanjut cepat.
                    </p>
                     <ul class="text-primary/60 text-sm space-y-2 inline-block text-left">
                        <li class="flex items-center justify-start gap-2">
                             <svg class="w-5 h-5 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            <span>Real-time Processing</span>
                        </li>
                        <li class="flex items-center justify-start gap-2">
                             <svg class="w-5 h-5 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                             <span>Laporan Komprehensif</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Feature 3: Mudah Digunakan (Right Image) -->
            <div class="flex flex-col md:flex-row items-center gap-8 md:gap-24 relative group">
                <!-- Center Node -->
                <!-- Center Node (Icon) -->
                <div class="timeline-node absolute left-6 md:left-1/2 top-9 md:top-1/2 -translate-x-1/2 md:-translate-y-1/2 h-12 w-12 bg-surface border-4 border-accent rounded-full z-10 flex items-center justify-center shadow-[0_0_20px_rgba(var(--accent),0.5)] transition-all duration-500">
                    <svg class="w-6 h-6 text-secondary transition-colors duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                    </svg>
                </div>

                <!-- Text Content (Left) -->
                <div class="w-full md:w-1/2 text-left md:text-right pl-20 md:pl-0 md:pr-12 order-1">
                     <!-- Mobile Image (Below Icon) -->
                    <div class="block md:hidden relative mb-0 transition-transform duration-500 feature-image">
                        <img src="{{ asset('image/feature/mudah-digunakan.png') }}" alt="User Friendly Interface" class="w-full h-56 object-contain">
                    </div>
                    <h3 class="text-2xl md:text-3xl font-serif font-bold mb-2 md:mb-6 text-primary mt-0">Mudah Digunakan</h3>
                    <p class="text-primary/70 leading-relaxed text-lg mb-8">
                        Dirancang dengan kesederhanaan, membuat analisis kompleks dapat diakses oleh semua orang. Antarmuka yang intuitif dan user-friendly memastikan Anda dapat menavigasi setiap fitur tanpa hambatan, bahkan tanpa latar belakang teknis sekalipun.
                    </p>
                    <ul class="text-primary/60 text-sm space-y-2 block md:inline-block text-left md:text-right">
                        <li class="flex items-center justify-start md:justify-end gap-2">
                             <span>User Friendly</span>
                             <svg class="w-5 h-5 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </li>
                        <li class="flex items-center justify-start md:justify-end gap-2">
                             <span>Tanpa Coding</span>
                             <svg class="w-5 h-5 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </li>
                    </ul>
                </div>

                <!-- Image (Right) -->
                 <div class="hidden md:block w-full md:w-1/2 pl-8 md:pl-12 order-2">
                    <div class="relative transition-transform duration-500 feature-image">
                        <img src="{{ asset('image/feature/mudah-digunakan.png') }}" alt="User Friendly Interface" class="w-full h-80 md:h-[500px] object-contain">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Timeline Animation Script -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const section = document.querySelector('#features');
            const timelineBase = document.querySelector('#timeline-base');
            const progressBar = document.querySelector('#timeline-progress');
            const nodes = document.querySelectorAll('.timeline-node');
            
            if (!section || !progressBar || !timelineBase) return;

            window.addEventListener('scroll', () => {
                const sectionRect = section.getBoundingClientRect();
                const windowHeight = window.innerHeight;
                
                // Calculate how much of the section has been scrolled
                // Start filling when the section is in the middle of the screen
                const startOffset = windowHeight * 0.5;
                const endOffset = windowHeight * 0.5;
                
                let scrollPercentage = (windowHeight - sectionRect.top - startOffset) / (sectionRect.height - startOffset + endOffset);
                
                // Clamp percentage between 0 and 1
                scrollPercentage = Math.max(0, Math.min(1, scrollPercentage));
                
                // Update progress bar height
                progressBar.style.height = `${scrollPercentage * 100}%`;
                
                // Check nodes
                nodes.forEach(node => {
                    const nodeRect = node.getBoundingClientRect();
                    const lineRect = timelineBase.getBoundingClientRect();
                    
                    // The line's bottom position based on current progress
                    const lineCurrentBottom = lineRect.top + (lineRect.height * scrollPercentage);
                    
                    // If the line has passed the center of the node
                    const nodeCenter = nodeRect.top + (nodeRect.height / 2);
                    
                    if (lineCurrentBottom >= nodeCenter) {
                        // Activate node
                        node.classList.remove('bg-surface', 'border-accent');
                        node.classList.add('bg-primary', 'border-primary', 'scale-110');
                        
                        // Change icon color
                        const icon = node.querySelector('svg');
                        if (icon) {
                            icon.classList.remove('text-secondary');
                            icon.classList.add('text-white');
                        }

                        // Activate Images in the same group
                        const group = node.closest('.group');
                        if (group) {
                            const images = group.querySelectorAll('.feature-image');
                            images.forEach(img => img.classList.add('-translate-y-4', 'scale-105'));
                        }
                    } else {
                        // Deactivate node
                        node.classList.add('bg-surface', 'border-accent');
                        node.classList.remove('bg-primary', 'border-primary', 'scale-110');
                        
                        // Revert icon color
                        const icon = node.querySelector('svg');
                        if (icon) {
                            icon.classList.add('text-secondary');
                            icon.classList.remove('text-white');
                        }

                        // Deactivate Images
                        const group = node.closest('.group');
                        if (group) {
                            const images = group.querySelectorAll('.feature-image');
                            images.forEach(img => img.classList.remove('-translate-y-4', 'scale-105'));
                        }
                    }
                });
            });
        });
    </script>
</section>
