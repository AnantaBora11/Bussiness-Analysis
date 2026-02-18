@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <form action="{{ route('admin.description.update') }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-3xl font-serif font-bold text-primary">Deskripsi Hasil</h1>
                <p class="text-primary/60 mt-1">Atur teks rekomendasi berdasarkan skor Certainty Factor.</p>
            </div>
            <button type="submit" class="bg-primary text-white px-6 py-2 rounded-full font-bold hover:bg-secondary transition-colors shadow-lg">
                Simpan Perubahan
            </button>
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

        <div class="space-y-8">
            <div>
                <div class="space-y-6">
                    @foreach($analysisResults as $result)
                        <div class="bg-white rounded-xl shadow-sm border border-primary/5 p-6 hover:shadow-md transition-shadow">
                            <h3 class="text-lg font-bold text-primary mb-4 border-b border-primary/5 pb-2">{{ $result->title }}</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-xs font-bold text-primary/60 uppercase tracking-wider mb-2">Deskripsi</label>
                                    <textarea name="descriptions[{{ $result->id }}]" rows="5" class="w-full rounded-lg border-primary/10 bg-surface/30 shadow-sm focus:border-primary focus:ring-primary placeholder-primary/30 text-sm leading-relaxed" placeholder="Jelaskan detail strategi ini...">{{ $result->description }}</textarea>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-primary/60 uppercase tracking-wider mb-2">Rekomendasi (Poin-poin)</label>
                                    <textarea name="recommendations[{{ $result->id }}]" rows="5" class="w-full rounded-lg border-primary/10 bg-surface/30 shadow-sm focus:border-primary focus:ring-primary placeholder-primary/30 text-sm leading-relaxed font-mono" placeholder="• Langkah 1&#10;• Langkah 2&#10;• Langkah 3">{{ $result->recommendation }}</textarea>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
