@extends('layouts.admin')

@section('content')
<div class="space-y-8" x-data="{ activeTab: '{{ session('tab', 'gejala') }}' }">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-3xl font-serif font-bold text-primary">Representasi Pengetahuan</h1>
            <p class="text-primary/60 mt-1">Basis pengetahuan sistem pakar: Gejala, Strategi, dan Aturan.</p>
        </div>
    </div>

    <!-- Tabs Navigation -->
    <div class="border-b border-primary/10">
        <nav class="-mb-px flex space-x-8" aria-label="Tabs">
            <button @click="activeTab = 'gejala'" 
                :class="activeTab === 'gejala' ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                class="whitespace-nowrap py-4 px-1 border-b-2 font-bold text-sm transition-colors">
                Data Gejala ({{ count($symptoms) }})
            </button>
            <button @click="activeTab = 'strategi'" 
                :class="activeTab === 'strategi' ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                class="whitespace-nowrap py-4 px-1 border-b-2 font-bold text-sm transition-colors">
                Data Strategi/Hasil ({{ count($strategies) }})
            </button>
            <button @click="activeTab = 'aturan'" 
                :class="activeTab === 'aturan' ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                class="whitespace-nowrap py-4 px-1 border-b-2 font-bold text-sm transition-colors">
                Basis Aturan ({{ count($rules) }})
            </button>
        </nav>
    </div>

    <!-- Content Sections -->
    
    <!-- 1. Gejala Table -->
    <div x-show="activeTab === 'gejala'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
        <div class="bg-white rounded-xl shadow-sm border border-primary/5 overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead class="bg-primary/5">
                    <tr>
                        <th class="py-4 px-6 text-xs font-bold text-primary/60 uppercase tracking-wider w-24">Kode</th>
                        <th class="py-4 px-6 text-xs font-bold text-primary/60 uppercase tracking-wider">Deskripsi Gejala</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-primary/5">
                    @foreach($symptoms as $sym)
                    <tr class="hover:bg-primary/5 transition-colors">
                        <td class="py-4 px-6 font-bold text-primary">{{ $sym['code'] }}</td>
                        <td class="py-4 px-6 text-gray-700">{{ $sym['description'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- 2. Strategi Table -->
    <div x-show="activeTab === 'strategi'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" style="display: none;">
        <div class="bg-white rounded-xl shadow-sm border border-primary/5 overflow-hidden">
             <table class="w-full text-left border-collapse">
                <thead class="bg-primary/5">
                    <tr>
                        <th class="py-4 px-6 text-xs font-bold text-primary/60 uppercase tracking-wider w-24">Kode</th>
                        <th class="py-4 px-6 text-xs font-bold text-primary/60 uppercase tracking-wider">Nama Strategi (Diagnosa)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-primary/5">
                    @foreach($strategies as $str)
                    <tr class="hover:bg-primary/5 transition-colors">
                        <td class="py-4 px-6 font-bold text-secondary">{{ $str['code'] }}</td>
                        <td class="py-4 px-6 text-gray-700 font-bold">{{ $str['name'] }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- 3. Aturan Table -->
    <div x-show="activeTab === 'aturan'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" style="display: none;">
        <div class="bg-white rounded-xl shadow-sm border border-primary/5 overflow-hidden">
             <!-- Simple Filter or just List -->

             <table class="w-full text-left border-collapse">
                <thead class="bg-primary/5">
                    <tr>
                        <th class="py-4 px-6 text-xs font-bold text-primary/60 uppercase tracking-wider w-1/3">Gejala</th>
                        <th class="py-4 px-6 text-xs font-bold text-primary/60 uppercase tracking-wider w-2/3">Strategi Terkait & Nilai CF</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-primary/5 text-sm">
                    @foreach($rules as $rule)
                    <tr class="hover:bg-primary/5 transition-colors group">
                        <td class="py-4 px-6 align-top">
                            <div class="flex flex-col">
                                <span class="font-bold text-primary text-base mb-1">{{ $rule['symptom_code'] }}</span>
                                <span class="text-gray-600 leading-relaxed">{{ $rule['symptom_text'] }}</span>
                            </div>
                        </td>
                        <td class="py-4 px-6 align-top">
                             <div class="space-y-3">
                                @foreach($rule['strategies'] as $strategy)
                                <div class="flex items-start justify-between p-3 bg-white/50 rounded-lg border border-primary/5 hover:border-primary/20 transition-colors">
                                    <div class="flex-1 mr-4">
                                        <div class="flex items-center gap-2 mb-1">
                                            <span class="font-bold text-secondary text-xs bg-secondary/10 px-2 py-0.5 rounded">{{ $strategy['code'] }}</span>
                                            <span class="font-bold text-gray-700 text-sm">{{ $strategy['text'] }}</span>
                                        </div>
                                    </div>
                                    <form action="{{ route('admin.knowledge.update', $strategy['id']) }}" method="POST" class="flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <div class="flex items-center gap-1 bg-white border border-primary/20 rounded-md px-2 py-1 focus-within:ring-2 focus-within:ring-primary/20">
                                            <span class="text-xs text-primary/60 font-medium">CF:</span>
                                            <input type="number" name="cf" value="{{ $strategy['cf'] }}" step="0.1" min="0" max="1" class="w-12 text-center text-xs font-bold text-primary bg-transparent outline-none border-none p-0 appearance-none hover:appearance-none focus:ring-0">
                                        </div>
                                        <button type="submit" class="p-1 rounded bg-secondary text-white hover:bg-primary transition-colors shadow-sm" title="Simpan Perubahan">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        </button>
                                    </form>
                                </div>
                                @endforeach
                             </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
