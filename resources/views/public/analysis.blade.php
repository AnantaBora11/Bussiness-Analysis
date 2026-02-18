@extends('layouts.public')

@section('header')
    <header id="analysis-navbar" class="fixed top-6 left-6 z-50 transition-all duration-300">
        <a href="{{ url('/') }}" id="analysis-brand" class="group flex items-center gap-2 bg-transparent text-white px-0 py-2 rounded-full transition-all duration-300">
            <!-- Back Arrow (Hidden initially) -->
            <span id="back-arrow" class="w-0 overflow-hidden opacity-0 -translate-x-4 transition-all duration-300 group-hover:w-auto group-hover:opacity-100 group-hover:translate-x-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </span>

            <span class="text-2xl font-serif font-bold tracking-wide">PRAL</span>
        </a>
    </header>

    <script>
        document.addEventListener('scroll', () => {
            const navbar = document.getElementById('analysis-navbar');
            const brand = document.getElementById('analysis-brand');
            const arrow = document.getElementById('back-arrow');

            if (window.scrollY > 50) {
                // Scrolled state
                brand.classList.remove('bg-transparent', 'px-0');
                brand.classList.add('bg-primary/90', 'backdrop-blur-md', 'text-white', 'shadow-xl', 'px-6', 'scale-90');

                // Show arrow
                arrow.classList.remove('w-0', 'overflow-hidden', 'opacity-0', '-translate-x-4');
                arrow.classList.add('w-auto', 'opacity-100', 'translate-x-0');
            } else {
                // Top state
                brand.classList.add('bg-transparent', 'text-white', 'px-0');
                brand.classList.remove('bg-primary/90', 'backdrop-blur-md', 'shadow-xl', 'px-6', 'scale-90');

                // Hide arrow
                arrow.classList.add('w-0', 'overflow-hidden', 'opacity-0', '-translate-x-4');
                arrow.classList.remove('w-auto', 'opacity-100', 'translate-x-0');
            }
        });
    </script>
@endsection

@section('content')
    <!-- Analysis Hero -->
    <section class="relative min-h-[40vh] flex items-center justify-center bg-primary text-white overflow-hidden pt-20 pb-10">
        <div class="absolute inset-0 z-0">
             <!-- Background Image -->
             <img src="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?q=80&w=2070&auto=format&fit=crop" class="absolute inset-0 w-full h-full object-cover opacity-10 mix-blend-overlay">

             <div class="absolute inset-0 bg-gradient-to-br from-primary via-primary/90 to-secondary/20"></div>
             <!-- Decorative bg pattern -->
             <div class="absolute top-0 right-0 w-96 h-96 bg-accent/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
             <div class="absolute bottom-0 left-0 w-64 h-64 bg-secondary/10 rounded-full blur-3xl translate-y-1/2 -translate-x-1/2"></div>
        </div>

        <div class="container mx-auto px-4 relative z-10 text-center">
            <span class="inline-block py-1 px-3 rounded-full bg-accent/20 border border-accent/30 text-accent text-sm font-bold tracking-widest mb-4 uppercase animate-fade-in-up">Sistem Pakar</span>
            <h1 class="text-4xl md:text-6xl font-serif font-bold mb-6 animate-fade-in-up delay-75">Analisis Bisnis</h1>
            <p class="text-lg md:text-xl text-surface/80 max-w-2xl mx-auto font-light leading-relaxed animate-fade-in-up delay-100">
                Silakan jawab 28 pertanyaan berikut untuk mendapatkan analisis mendalam mengenai potensi produk Anda menggunakan metode Certainty Factor.
            </p>
        </div>
    </section>

    <!-- Analysis Form Section -->
    <section class="py-16 bg-surface relative">
        <div class="absolute top-0 inset-x-0 h-24 bg-gradient-to-b from-primary/5 to-transparent pointer-events-none"></div>

        <div class="container mx-auto px-4">
            <form action="{{ route('analysis.result') }}" method="POST" class="max-w-5xl mx-auto">
                @csrf
                <div class="space-y-8">
                    @php
                        $options = [
                            ['label' => 'Tidak Yakin', 'value' => '0'],
                            ['label' => 'Kurang Yakin', 'value' => '0.2'],
                            ['label' => 'Ragu-ragu', 'value' => '0.4'],
                            ['label' => 'Cukup Yakin', 'value' => '0.6'],
                            ['label' => 'Yakin', 'value' => '0.8'],
                            ['label' => 'Sangat Yakin', 'value' => '1.0'],
                        ];

                        $globalIndex = 0;
                    @endphp

                    <!-- User Info Section (unchanged) -->
                    <div class="bg-white rounded-2xl p-6 md:p-8 shadow-sm shadow-primary/5 border border-primary/5 mb-8 animate-fade-in-up">
                        <h2 class="text-xl md:text-2xl font-sans font-bold text-primary mb-6 flex items-center gap-3">
                            <span class="bg-primary/10 p-2 rounded-lg">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            </span>
                            Data Diri & Bisnis
                        </h2>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-sm font-bold text-primary ml-1">Nama Lengkap <span class="text-red-500">*</span></label>
                                <input type="text" name="user_name" class="w-full rounded-xl border-primary/20 bg-surface/50 px-4 py-3 focus:border-primary focus:ring-primary transition-all" placeholder="Contoh: Budi Santoso" required>
                            </div>

                            <div class="space-y-2">
                                <label class="text-sm font-bold text-primary ml-1">No. WhatsApp <span class="text-red-500">*</span></label>
                                <input type="tel" name="phone" class="w-full rounded-xl border-primary/20 bg-surface/50 px-4 py-3 focus:border-primary focus:ring-primary transition-all" placeholder="Contoh: 08123456789" required>
                            </div>

                            <div class="space-y-2">
                                <label class="text-sm font-bold text-primary ml-1">Email <span class="text-primary/40 text-xs font-normal">(Opsional)</span></label>
                                <input type="email" name="email" class="w-full rounded-xl border-primary/20 bg-surface/50 px-4 py-3 focus:border-primary focus:ring-primary transition-all" placeholder="Contoh: budi@example.com">
                            </div>

                            <div class="space-y-2">
                                <label class="text-sm font-bold text-primary ml-1">Nama Produk/Brand <span class="text-red-500">*</span></label>
                                <input type="text" name="product_name" class="w-full rounded-xl border-primary/20 bg-surface/50 px-4 py-3 focus:border-primary focus:ring-primary transition-all" placeholder="Contoh: Keripik Pisang Mantap" required>
                            </div>

                            <div class="space-y-2">
                                <label class="text-sm font-bold text-primary ml-1">Nama Perusahaan <span class="text-primary/40 text-xs font-normal">(Opsional)</span></label>
                                <input type="text" name="company" class="w-full rounded-xl border-primary/20 bg-surface/50 px-4 py-3 focus:border-primary focus:ring-primary transition-all" placeholder="Contoh: PT. Maju Jaya">
                            </div>

                             <div class="space-y-2">
                                <label class="text-sm font-bold text-primary ml-1">Jabatan <span class="text-primary/40 text-xs font-normal">(Opsional)</span></label>
                                <input type="text" name="role" class="w-full rounded-xl border-primary/20 bg-surface/50 px-4 py-3 focus:border-primary focus:ring-primary transition-all" placeholder="Contoh: Pemilik / Marketing">
                            </div>
                        </div>
                    </div>

                    @foreach($categories as $categoryName => $questions)
                        <div class="space-y-4 animate-fade-in-up section-group">
                            <!-- Category Header -->
                            <div class="relative pb-2 overflow-visible">
                                <h2 class="inline-block relative text-xl md:text-2xl font-sans font-bold text-primary transition-colors duration-500 delay-300 title-text pl-5 pr-5 py-1.5">
                                    <span class="absolute left-0 top-0 bottom-0 w-1 bg-primary transition-all duration-700 ease-in-out origin-left highlight-bg rounded-sm"></span>
                                    <span class="relative z-10">{{ $categoryName }}</span>
                                </h2>
                            </div>

                            @foreach($questions as $symptom)
                                @php $globalIndex++; @endphp
                                <div class="bg-white rounded-2xl p-4 md:p-6 shadow-sm shadow-primary/5 border border-primary/5 transition-all duration-300 hover:shadow-md hover:-translate-y-0.5 group relative overflow-hidden">
                                    <!-- Number Watermark -->
                                    <span class="absolute -top-3 -right-3 text-5xl md:text-7xl font-sans font-bold text-primary/5 select-none pointer-events-none group-hover:text-primary/10 transition-colors">
                                        {{ $globalIndex }}
                                    </span>

                                    <div class="relative z-10 w-full">
                                        <div class="flex items-start gap-2 mb-3">
                                            <span class="text-xs font-mono text-primary/40 bg-primary/5 px-1.5 py-0.5 rounded mt-1">{{ $symptom->code }}</span>
                                            <h3 class="text-base md:text-lg font-sans font-semibold text-primary pr-8 leading-snug">
                                                {{ $symptom->description }}
                                            </h3>
                                        </div>

                                        <div class="grid grid-cols-3 md:grid-cols-6 gap-2">
                                            @foreach($options as $option)
                                                <label class="cursor-pointer relative">
                                                    <input type="radio" name="q_{{ $symptom->id }}" value="{{ $option['value'] }}" class="peer sr-only">
                                                    <div class="h-full py-2 px-1 flex flex-col items-center justify-center text-center rounded-lg border border-primary/10 bg-surface/50 text-primary/60 font-medium transition-all duration-200
                                                        hover:bg-accent/10 hover:border-accent/30
                                                        peer-checked:bg-primary peer-checked:text-white peer-checked:border-primary peer-checked:shadow-md peer-checked:scale-100
                                                        peer-checked:hover:bg-primary peer-checked:hover:border-primary
                                                        peer-focus:ring-2 peer-focus:ring-offset-1 peer-focus:ring-primary/20">
                                                        <span class="text-[10px] md:text-xs font-bold">{{ $option['label'] }}</span>
                                                    </div>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>

                <div class="mt-16 flex justify-center pb-12">
                    <button type="submit" class="group relative bg-primary text-white text-xl font-bold py-5 px-16 rounded-full shadow-2xl hover:bg-secondary transition-all duration-300 transform hover:-translate-y-1 overflow-hidden">
                        <span class="relative z-10 flex items-center gap-3">
                            Lihat Hasil Analisis
                            <svg class="w-6 h-6 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </span>
                        <div class="absolute inset-0 h-full w-full scale-0 rounded-full transition-all duration-300 group-hover:scale-110 group-hover:bg-white/10"></div>
                    </button>
                </div>
            </form>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const observerOptions = {
                root: null,
                rootMargin: '0px',
                threshold: 0.2
            };

            const observer = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const highlightBg = entry.target.querySelector('.highlight-bg');
                        const titleText = entry.target.querySelector('.title-text');

                        if (highlightBg) {
                            highlightBg.classList.remove('w-1');
                            highlightBg.classList.add('w-full');
                        }

                        if (titleText) {
                            setTimeout(() => {
                                titleText.classList.remove('text-primary');
                                titleText.classList.add('text-white');
                            }, 100);
                        }

                        observer.unobserve(entry.target);
                    }
                });
            }, observerOptions);

            document.querySelectorAll('.section-group').forEach(group => {
                observer.observe(group);
            });

            const radios = document.querySelectorAll('input[type="radio"]');
            const lastChecked = {};

            radios.forEach(radio => {
                if (radio.checked) {
                    lastChecked[radio.name] = radio;
                }
            });

            radios.forEach(radio => {
                radio.addEventListener('click', function(e) {
                    const name = this.name;

                    if (lastChecked[name] === this) {
                        this.checked = false;
                        delete lastChecked[name];
                    } else {
                        lastChecked[name] = this;
                    }
                });
            });
        });
    </script>
@endsection
