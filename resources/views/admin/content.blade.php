@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center bg-white p-6 rounded-2xl shadow-sm border border-primary/5">
        <div>
            <h1 class="text-3xl font-serif font-bold text-primary">Edit Konten</h1>
            <p class="text-primary/60 mt-1">Kelola seluruh konten halaman depan dari satu tempat.</p>
        </div>
    </div>

    @if(session('success'))
        <div id="toast-notification" class="fixed top-6 right-6 max-w-sm w-full bg-primary border border-white/10 text-white shadow-xl rounded-xl transform transition-transform duration-500 ease-out z-[100] animate-fade-in-up">
            <div class="p-4 flex items-center gap-4">
                <div class="bg-white/20 rounded-full p-2 flex-shrink-0">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <div class="flex-1">
                    <h4 class="font-bold text-sm">Berhasil!</h4>
                    <p class="text-xs text-white/80 leading-relaxed">{{ session('success') }}</p>
                </div>
                <button onclick="document.getElementById('toast-notification').remove()" class="p-1 hover:bg-white/10 rounded-full transition-colors text-white/80 hover:text-white">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>
        <script>
            setTimeout(() => {
                const toast = document.getElementById('toast-notification');
                if(toast) {
                    toast.style.transform = 'translateX(120%)';
                    setTimeout(() => toast.remove(), 500);
                }
            }, 5000);
        </script>
    @endif

    <form action="{{ route('admin.content.update') }}" method="POST">
        @csrf
        
        <div x-data="{ activeSection: 'hero' }" class="flex flex-col lg:flex-row gap-8">
            <!-- Sidebar Navigation -->
            <div class="w-full lg:w-64 flex-shrink-0">
                <div class="bg-white rounded-2xl shadow-sm border border-primary/5 overflow-hidden sticky top-6">
                    <nav class="flex flex-col p-2 space-y-1">
                        <button type="button" @click="activeSection = 'hero'"
                            :class="activeSection === 'hero' ? 'bg-primary text-white shadow-md' : 'text-primary/70 hover:bg-primary/5 hover:text-primary'"
                            class="flex items-center gap-3 px-4 py-3 text-sm font-bold rounded-xl transition-all duration-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            Hero Section
                        </button>
                        
                        <button type="button" @click="activeSection = 'features'"
                            :class="activeSection === 'features' ? 'bg-primary text-white shadow-md' : 'text-primary/70 hover:bg-primary/5 hover:text-primary'"
                            class="flex items-center gap-3 px-4 py-3 text-sm font-bold rounded-xl transition-all duration-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                            Fitur Unggulan
                        </button>
                        
                        <button type="button" @click="activeSection = 'about'"
                            :class="activeSection === 'about' ? 'bg-primary text-white shadow-md' : 'text-primary/70 hover:bg-primary/5 hover:text-primary'"
                            class="flex items-center gap-3 px-4 py-3 text-sm font-bold rounded-xl transition-all duration-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                            Tentang Kami
                        </button>
                        
                        <button type="button" @click="activeSection = 'contact'"
                            :class="activeSection === 'contact' ? 'bg-primary text-white shadow-md' : 'text-primary/70 hover:bg-primary/5 hover:text-primary'"
                            class="flex items-center gap-3 px-4 py-3 text-sm font-bold rounded-xl transition-all duration-200">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            Kontak & Footer
                        </button>
                    </nav>
                </div>
                
                <div class="mt-6 flex justify-center">
                    <button type="submit" class="w-full bg-secondary text-white px-6 py-3 rounded-xl font-bold hover:bg-secondary/90 transform hover:-translate-y-0.5 transition-all shadow-lg shadow-secondary/20 flex justify-center items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                        Simpan Perubahan
                    </button>
                </div>
            </div>

            <!-- Content Area -->
            <div class="flex-1 space-y-6">
                
                <!-- Hero Section -->
                <div x-show="activeSection === 'hero'" class="bg-white rounded-2xl shadow-sm border border-primary/5 p-8 animate-fade-in-up">
                    <div class="border-b border-primary/10 pb-6 mb-8">
                        <h2 class="text-2xl font-serif font-bold text-primary">Hero Section</h2>
                        <p class="text-primary/60 mt-1">Bagian paling atas halaman yang pertama dilihat pengunjung.</p>
                    </div>

                    <div class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-sm font-bold text-primary ml-1">Judul Utama</label>
                                <input type="text" name="hero_title" value="{{ $hero['title'] ?? '' }}" 
                                    class="w-full rounded-xl border-primary/20 bg-surface/50 px-4 py-3 focus:border-primary focus:ring-primary transition-all">
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-bold text-primary ml-1">Highlight (Teks Miring)</label>
                                <input type="text" name="hero_title_highlight" value="{{ $hero['title_highlight'] ?? '' }}" 
                                    class="w-full rounded-xl border-primary/20 bg-surface/50 px-4 py-3 focus:border-primary focus:ring-primary transition-all text-accent font-serif italic">
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-bold text-primary ml-1">Sub-judul / Deskripsi</label>
                            <textarea rows="4" name="hero_subtitle" 
                                class="w-full rounded-xl border-primary/20 bg-surface/50 px-4 py-3 focus:border-primary focus:ring-primary transition-all resize-none">{{ $hero['subtitle'] ?? '' }}</textarea>
                            <p class="text-xs text-primary/50 text-right">Disarankan maksimal 2 kalimat.</p>
                        </div>
                    </div>
                </div>

                <!-- Features Section -->
                <div x-show="activeSection === 'features'" class="space-y-6 animate-fade-in-up">
                    <div class="bg-white rounded-2xl shadow-sm border border-primary/5 p-8">
                        <div class="border-b border-primary/10 pb-6 mb-6">
                            <h2 class="text-2xl font-serif font-bold text-primary">Fitur Unggulan</h2>
                            <p class="text-primary/60 mt-1">Tiga poin utama yang menjelaskan keunggulan layanan.</p>
                        </div>

                        <div class="space-y-8">
                            @for($i = 0; $i < 3; $i++)
                                <div class="bg-surface/30 rounded-xl p-6 border border-primary/5 relative group hover:border-primary/20 transition-all">
                                    <h4 class="absolute -top-3 left-4 bg-primary text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider shadow-sm">Fitur {{ $i + 1 }}</h4>
                                    
                                    <div class="mt-4 space-y-4">
                                        <div class="space-y-2">
                                            <label class="text-sm font-bold text-primary ml-1">Judul Fitur</label>
                                            <input type="text" name="feature_{{ $i }}_title" value="{{ $features[$i]['title'] ?? '' }}" 
                                                class="w-full rounded-lg border-primary/20 bg-white px-4 py-2 focus:border-primary focus:ring-primary transition-all font-bold">
                                        </div>
                                        <div class="space-y-2">
                                            <label class="text-sm font-bold text-primary ml-1">Deskripsi</label>
                                            <textarea rows="3" name="feature_{{ $i }}_description" 
                                                class="w-full rounded-lg border-primary/20 bg-white px-4 py-2 focus:border-primary focus:ring-primary transition-all resize-none">{{ $features[$i]['description'] ?? '' }}</textarea>
                                        </div>
                                    </div>
                                </div>
                            @endfor
                        </div>
                    </div>
                </div>

                <!-- About Section -->
                <div x-show="activeSection === 'about'" class="bg-white rounded-2xl shadow-sm border border-primary/5 p-8 animate-fade-in-up">
                    <div class="border-b border-primary/10 pb-6 mb-8">
                        <h2 class="text-2xl font-serif font-bold text-primary">Tentang Kami</h2>
                        <p class="text-primary/60 mt-1">Informasi mengenai tim atau perusahaan.</p>
                    </div>

                    <div class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-sm font-bold text-primary ml-1">Judul Section</label>
                                <input type="text" name="about_title" value="{{ $about['title'] ?? '' }}" 
                                    class="w-full rounded-xl border-primary/20 bg-surface/50 px-4 py-3 focus:border-primary focus:ring-primary transition-all">
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-bold text-primary ml-1">Highlight (Gradasi)</label>
                                <input type="text" name="about_title_highlight" value="{{ $about['title_highlight'] ?? '' }}" 
                                    class="w-full rounded-xl border-primary/20 bg-surface/50 px-4 py-3 focus:border-primary focus:ring-primary transition-all font-bold text-transparent bg-clip-text bg-gradient-to-r from-primary to-secondary">
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-bold text-primary ml-1">Paragraf 1</label>
                            <textarea rows="3" name="about_paragraph1" 
                                class="w-full rounded-xl border-primary/20 bg-surface/50 px-4 py-3 focus:border-primary focus:ring-primary transition-all resize-none">{{ $about['paragraph1'] ?? '' }}</textarea>
                        </div>
                        
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-primary ml-1">Paragraf 2</label>
                            <textarea rows="3" name="about_paragraph2" 
                                class="w-full rounded-xl border-primary/20 bg-surface/50 px-4 py-3 focus:border-primary focus:ring-primary transition-all resize-none">{{ $about['paragraph2'] ?? '' }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Contact Section -->
                <div x-show="activeSection === 'contact'" class="bg-white rounded-2xl shadow-sm border border-primary/5 p-8 animate-fade-in-up">
                    <div class="border-b border-primary/10 pb-6 mb-8">
                        <h2 class="text-2xl font-serif font-bold text-primary">Kontak & Informasi</h2>
                        <p class="text-primary/60 mt-1">Detail kontak yang ditampilkan di footer dan halaman kontak.</p>
                    </div>

                    <div class="space-y-6">
                        <div class="space-y-2">
                            <label class="text-sm font-bold text-primary ml-1">Judul Kontak</label>
                            <input type="text" name="contact_title" value="{{ $contact['title'] ?? '' }}" 
                                class="w-full rounded-xl border-primary/20 bg-surface/50 px-4 py-3 focus:border-primary focus:ring-primary transition-all">
                        </div>

                        <div class="space-y-2">
                            <label class="text-sm font-bold text-primary ml-1">Pesan Ajakan / Sub-judul</label>
                            <textarea rows="2" name="contact_subtitle" 
                                class="w-full rounded-xl border-primary/20 bg-surface/50 px-4 py-3 focus:border-primary focus:ring-primary transition-all resize-none">{{ $contact['subtitle'] ?? '' }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-primary/5">
                            <div class="space-y-2">
                                <label class="text-sm font-bold text-primary ml-1">Alamat Email</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor"><path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" /><path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" /></svg>
                                    </div>
                                    <input type="email" name="contact_email" value="{{ $contact['email'] ?? '' }}" 
                                        class="w-full rounded-xl border-primary/20 bg-surface/50 pl-10 pr-4 py-3 focus:border-primary focus:ring-primary transition-all">
                                </div>
                            </div>
                            <div class="space-y-2">
                                <label class="text-sm font-bold text-primary ml-1">Nomor Telepon</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor"><path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z" /></svg>
                                    </div>
                                    <input type="text" name="contact_phone" value="{{ $contact['phone'] ?? '' }}" 
                                        class="w-full rounded-xl border-primary/20 bg-surface/50 pl-10 pr-4 py-3 focus:border-primary focus:ring-primary transition-all">
                                </div>
                            </div>
                            <div class="space-y-2 md:col-span-2">
                                <label class="text-sm font-bold text-primary ml-1">Lokasi Fisik</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <svg class="h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" /></svg>
                                    </div>
                                    <input type="text" name="contact_location" value="{{ $contact['location'] ?? '' }}" 
                                        class="w-full rounded-xl border-primary/20 bg-surface/50 pl-10 pr-4 py-3 focus:border-primary focus:ring-primary transition-all">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
