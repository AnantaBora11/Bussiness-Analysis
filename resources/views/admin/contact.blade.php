@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-serif font-bold text-primary">Kontak Masuk</h1>
            <p class="text-primary/60 mt-1">Pesan yang dikirim melalui formulir kontak.</p>
        </div>
    </div>

    <div class="grid gap-4">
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

        @forelse($messages as $message)
            <!-- Message Item -->
            <div class="bg-white rounded-xl shadow-sm border border-primary/5 p-5 hover:shadow-md transition-all duration-300 group flex gap-4 items-start">
                
                <!-- Avatar -->
                <div class="flex-shrink-0">
                    <div class="w-10 h-10 rounded-full bg-primary text-white flex items-center justify-center font-bold text-lg shadow-sm">
                        {{ substr($message->first_name, 0, 1) }}
                    </div>
                </div>

                <!-- Content -->
                <div class="flex-1 min-w-0">
                    <!-- Header: Name, Email, Date -->
                    <div class="flex justify-between items-start mb-1.5">
                        <div>
                            <h3 class="text-sm font-bold text-gray-900 leading-tight group-hover:text-primary transition-colors">
                                {{ $message->first_name }} {{ $message->last_name }}
                            </h3>
                            <a href="mailto:{{ $message->email }}" class="text-xs text-gray-500 hover:text-primary transition-colors flex items-center gap-1 mt-0.5">
                                {{ $message->email }}
                            </a>
                        </div>
                        <span class="text-[10px] md:text-xs font-medium text-gray-400 whitespace-nowrap ml-2 bg-gray-50 px-2 py-1 rounded-full border border-gray-100">
                            {{ $message->created_at->format('d M, H:i') }}
                        </span>
                    </div>

                    <!-- Message Body -->
                    <div class="bg-gray-50 rounded-lg p-3 text-gray-700 text-sm leading-relaxed border border-gray-100 mb-3">
                        {{ $message->message }}
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center gap-2">
                        <a href="mailto:{{ $message->email }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white border border-gray-200 text-gray-600 text-xs font-bold rounded-lg hover:bg-primary hover:text-white hover:border-primary transition-all duration-200 shadow-sm">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path></svg>
                            Balas
                        </a>
                        
                        <form action="{{ route('admin.contact.destroy', $message->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pesan ini?');" class="ml-auto">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-red-50 text-red-600 text-xs font-bold rounded-lg hover:bg-red-600 hover:text-white transition-all duration-200">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="flex flex-col items-center justify-center py-16 text-center bg-white rounded-xl border-2 border-dashed border-gray-100">
                <div class="w-12 h-12 bg-gray-50 rounded-full flex items-center justify-center text-gray-300 mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                </div>
                <h3 class="text-base font-bold text-gray-900 mb-1">Belum Ada Pesan</h3>
                <p class="text-xs text-gray-500 max-w-xs mx-auto">Kotak masuk Anda masih kosong.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
