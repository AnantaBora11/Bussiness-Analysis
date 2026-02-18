@extends('layouts.public')

@section('header')
    <header id="navbar" class="fixed w-full z-50 transition-all duration-500 py-2 px-4">
        <div id="navbar-container" class="container mx-auto flex justify-between items-center bg-primary/90 backdrop-blur-md shadow-xl max-w-4xl mx-auto rounded-full px-6 py-3">
            <a href="{{ url('/') }}" class="text-2xl font-serif font-bold text-white transition-colors duration-300">
                PRAL
            </a>
            <nav class="hidden md:flex space-x-8">
                <a href="{{ url('/') }}#features" class="text-white hover:text-accent transition-colors font-medium">Fitur</a>
                <a href="{{ url('/') }}#product-info" class="text-white hover:text-accent transition-colors font-medium">Kapabilitas</a>
                <a href="{{ url('/') }}#about" class="text-white hover:text-accent transition-colors font-medium">Tentang Kami</a>
                <a href="{{ url('/') }}#contact" class="text-white hover:text-accent transition-colors font-medium">Hubungi Kami</a>
            </nav>
            <div class="flex items-center space-x-4">
                <a href="{{ url('/analysis') }}" class="bg-accent hover:bg-white hover:text-primary text-primary px-6 py-2 rounded-full text-sm font-bold transition-all shadow-lg">
                    Analisis Ulang
                </a>
            </div>
        </div>
    </header>
@endsection

@section('content')
    <section class="min-h-screen bg-surface pt-32 pb-20 px-4">
        <div class="container mx-auto max-w-6xl">
            <!-- Header Result -->
            <div class="text-center mb-16 animate-fade-in-up">
                <span class="inline-block py-1 px-3 rounded-full bg-primary/10 text-primary text-sm font-bold tracking-widest mb-4 uppercase">Hasil Analisis</span>
                <h1 class="text-4xl md:text-5xl font-serif font-bold text-primary mb-6">Diagnosis Bisnis Anda</h1>
                <p class="text-lg text-primary/70 max-w-2xl mx-auto font-light leading-relaxed">
                    Berdasarkan metode Certainty Factor, berikut adalah potensi keberhasilan produk Anda di pasar saat ini.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
                <!-- Score Card -->
                <div class="lg:col-span-1 animate-fade-in-up delay-100">
                    <div class="bg-white rounded-[2.5rem] p-8 shadow-xl shadow-primary/5 border border-primary/5 relative overflow-hidden group">
                        <div class="absolute top-0 right-0 w-64 h-64 bg-secondary/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
                        
                        <div class="relative z-10 flex flex-col h-full items-center text-center">
                            <h3 class="text-primary/60 font-bold uppercase tracking-widest mb-6 text-sm">Rekomendasi Utama</h3>
                            
                            <!-- Main Result Icon/Score -->
                            <div class="relative w-48 h-48 mb-8">
                                <svg class="w-full h-full transform -rotate-90">
                                    <circle cx="96" cy="96" r="88" stroke="currentColor" stroke-width="12" fill="transparent" class="text-surface" />
                                    <circle cx="96" cy="96" r="88" stroke="currentColor" stroke-width="12" fill="transparent" stroke-dasharray="552" stroke-dashoffset="{{ 552 - (552 * $main_result['score'] / 100) }}" class="text-primary transition-all duration-1000 ease-out" />
                                </svg>
                                <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-center">
                                    <span class="text-5xl font-serif font-bold text-primary">{{ $main_result['score'] }}<span class="text-2xl align-top">%</span></span>
                                </div>
                            </div>

                            <h2 class="text-2xl font-serif font-bold text-primary mb-8 leading-tight px-4">
                                {{ $main_result['title'] }}
                            </h2>
                            
                            <!-- Description removed as requested -->

                            <!-- Top 4 Alternatives (Peluang Lainnya) -->
                            <div class="w-full bg-surface/30 rounded-2xl p-6 text-left space-y-5">
                                <h4 class="text-xs font-bold text-primary/50 uppercase tracking-wider mb-2">Peluang Lainnya</h4>
                                
                                @foreach($alternatives as $alt)
                                <div class="group/item">
                                    <div class="flex justify-between items-end mb-2">
                                        <div class="text-sm font-bold text-primary max-w-[70%] leading-tight">{{ $alt['title'] }}</div>
                                        <div class="text-sm font-bold text-secondary">{{ $alt['score'] }}%</div>
                                    </div>
                                    <div class="w-full bg-white h-1.5 rounded-full overflow-hidden">
                                        <div class="bg-secondary h-full" style="width: {{ $alt['score'] }}%"></div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Analysis Details (Rincian Rekomendasi) -->
                <div class="lg:col-span-2 animate-fade-in-up delay-200">
                    <div class="bg-white rounded-[2.5rem] p-8 md:p-12 shadow-xl shadow-primary/5 border border-primary/5 h-full relative overflow-hidden">
                        <h3 class="text-2xl font-serif font-bold text-primary mb-8 border-b border-primary/10 pb-4">Rincian Rekomendasi</h3>
                        
                        <div class="space-y-6">
                             {{-- Loop only top 3 --}}
                             @foreach($all_results as $index => $res)
                                @if($index < 3)
                                    @if($index === 0)
                                        {{-- First item always visible --}}
                                        <div class="flex gap-4 items-start p-6 hover:bg-surface/50 rounded-2xl transition-colors ring-1 ring-primary/5 bg-primary/5">
                                            <div class="bg-primary text-white w-10 h-10 flex items-center justify-center rounded-xl font-bold shrink-0 shadow-lg shadow-primary/20">
                                                {{ $index + 1 }}
                                            </div>
                                            <div class="w-full">
                                                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-3 gap-2">
                                                    <h4 class="font-bold text-primary text-xl leading-tight font-serif">{{ $res['title'] }}</h4>
                                                    <span class="text-sm font-bold bg-white px-3 py-1 rounded-full text-primary shadow-sm border border-primary/10">{{ $res['score'] }}%</span>
                                                </div>
                                                <p class="text-primary/70 leading-relaxed font-sans text-base mb-4">
                                                    {{ $res['description'] ?? 'No description available.' }}
                                                </p>
                                                
                                                @if(!empty($res['recommendation']))
                                                    <div class="bg-surface/40 p-5 rounded-xl border border-primary/5">
                                                        <h5 class="text-xs font-bold text-primary/60 uppercase tracking-widest mb-3 flex items-center gap-2">
                                                            <svg class="w-4 h-4 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                                                            Rekomendasi Aksi
                                                        </h5>
                                                        <ul class="space-y-2">
                                                            @foreach(explode("\n", $res['recommendation']) as $line)
                                                                @if(trim($line))
                                                                    <li class="flex gap-3 text-primary/80 text-sm leading-relaxed">
                                                                        <span class="text-secondary font-bold text-lg leading-none mt-0.5">•</span>
                                                                        <span>{{ str_replace(['•', '-'], '', trim($line)) }}</span>
                                                                    </li>
                                                                @endif
                                                            @endforeach
                                                        </ul>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                @endif
                             @endforeach

                             {{-- Dropdown for items 2 and 3 --}}
                             <div class="mt-4">
                                <button onclick="toggleDetails()" class="w-full flex items-center justify-between p-4 bg-surface/30 rounded-2xl hover:bg-surface/50 hover:shadow-md transition-all duration-300 cursor-pointer group select-none">
                                    <span class="font-bold text-primary text-sm uppercase tracking-wider group-hover:text-secondary transition-colors">Lihat Rekomendasi Lainnya (2 & 3)</span>
                                    <svg id="details-arrow" class="w-5 h-5 text-primary transition-transform duration-300 group-hover:text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </button>
                                
                                <div id="details-content" class="space-y-4 mt-4 origin-top hidden">
                                     @foreach($all_results as $index => $res)
                                        @if($index >= 1 && $index < 3)
                                            <div class="flex gap-4 items-start p-6 hover:bg-surface/50 rounded-2xl transition-colors border border-primary/5 cursor-default hover:shadow-sm">
                                                <div class="bg-surface w-10 h-10 flex items-center justify-center rounded-xl font-bold text-primary/50 shrink-0">
                                                    {{ $index + 1 }}
                                                </div>
                                                <div class="w-full">
                                                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-3 gap-2">
                                                        <h4 class="font-bold text-primary text-xl leading-tight font-serif">{{ $res['title'] }}</h4>
                                                        <span class="text-sm font-bold text-secondary">{{ $res['score'] }}%</span>
                                                    </div>
                                                <p class="text-primary/70 leading-relaxed font-sans text-base mb-4">
                                                    {{ $res['description'] ?? 'No description available.' }}
                                                </p>

                                                @if(!empty($res['recommendation']))
                                                    <div class="bg-surface/40 p-5 rounded-xl border border-primary/5">
                                                        <h5 class="text-xs font-bold text-primary/60 uppercase tracking-widest mb-3 flex items-center gap-2">
                                                            <svg class="w-4 h-4 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                                                            Rekomendasi Aksi
                                                        </h5>
                                                        <ul class="space-y-2">
                                                            @foreach(explode("\n", $res['recommendation']) as $line)
                                                                @if(trim($line))
                                                                    <li class="flex gap-3 text-primary/80 text-sm leading-relaxed">
                                                                        <span class="text-secondary font-bold text-lg leading-none mt-0.5">•</span>
                                                                        <span>{{ str_replace(['•', '-'], '', trim($line)) }}</span>
                                                                    </li>
                                                                @endif
                                                            @endforeach
                                                        </ul>
                                                    </div>
                                                @endif
                                                </div>
                                            </div>
                                        @endif
                                     @endforeach
                                </div>
                             </div>

                            <!-- Inputs Summary Dropdown -->
                            <div class="bg-primary/5 border border-primary/10 rounded-2xl mt-8 overflow-hidden transition-all duration-300 hover:shadow-md">
                                <button onclick="toggleInputs()" class="w-full flex items-center justify-between p-5 cursor-pointer hover:bg-white/50 transition-colors">
                                    <h4 class="font-bold text-primary flex items-center gap-2">
                                        <span>Masukan Anda</span>
                                        <span class="text-xs font-normal bg-primary/10 px-2 py-0.5 rounded-full text-primary/70">Review Jawaban</span>
                                    </h4>
                                    <svg id="inputs-arrow" class="w-5 h-5 text-primary/60 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </button>
                                
                                <div id="inputs-content" class="px-6 pb-6 pt-2 border-t border-primary/5 hidden">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-4 text-sm">
                                        @foreach($inputs as $key => $val)
                                            <div class="flex justify-between items-start border-b border-primary/5 pb-2 group hover:bg-white/50 p-1 rounded transition-colors">
                                                <span class="text-primary/70 font-sans pr-4">{{ Str::limit($key, 40) }}</span>
                                                <span class="font-bold text-primary whitespace-nowrap text-xs bg-white px-2 py-1 rounded shadow-sm border border-primary/5">{{ $val }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Data Summary Input Removed as it is now integrated above -->
            <div class="hidden"></div>
            
            <div class="mt-12 text-center animate-fade-in-up delay-500 flex flex-col md:flex-row justify-center gap-4">
                <a href="{{ route('analysis.download_pdf') }}" class="inline-flex items-center gap-3 bg-primary text-white font-bold py-4 px-10 rounded-xl hover:bg-white hover:text-primary border-2 border-primary transition-colors shadow-lg shadow-primary/30">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Download PDF
                </a>
                
                <a href="{{ url('/') }}#contact" class="inline-flex items-center gap-3 bg-secondary text-white font-bold py-4 px-10 rounded-xl hover:bg-primary transition-colors shadow-lg shadow-secondary/30">
                    Hubungi Konsultan Kami
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </a>
            </div>
        </div>
    </section>

    <script>
        function toggleDetails() {
            const content = document.getElementById('details-content');
            const arrow = document.getElementById('details-arrow');
            content.classList.toggle('hidden');
            arrow.classList.toggle('rotate-180');
        }

        function toggleInputs() {
            const content = document.getElementById('inputs-content');
            const arrow = document.getElementById('inputs-arrow');
            content.classList.toggle('hidden');
            arrow.classList.toggle('rotate-180');
        }
    </script>
@endsection
