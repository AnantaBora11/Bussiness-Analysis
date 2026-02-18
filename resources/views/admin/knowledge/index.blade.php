@extends('layouts.admin')

@section('title', 'Knowledge Base Management')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center bg-white p-6 rounded-2xl shadow-sm border border-primary/5">
        <div>
            <h1 class="text-2xl font-serif font-bold text-primary">
                Knowledge Base
            </h1>
            <p class="text-primary/60 text-sm mt-1">Manage Expert System Data</p>
        </div>
    </div>

    <!-- Feedback -->
    @if(session('success'))
        <div class="bg-secondary/10 border border-secondary/20 text-secondary-dark p-4 rounded-xl flex items-center gap-3">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span class="font-medium text-secondary">{{ session('success') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-500/10 border border-red-500/20 text-red-600 p-4 rounded-xl flex items-center gap-3">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span class="font-medium">{{ session('error') }}</span>
        </div>
    @endif

    <!-- Tabs Navigation -->
    <div x-data="{ activeTab: '{{ session('tab', 'gejala') }}' }" class="space-y-6">
        <div class="flex gap-2 border-b border-primary/10 overflow-x-auto pb-1">
            <button @click="activeTab = 'gejala'" 
                :class="{ 'text-primary border-primary bg-primary/5': activeTab === 'gejala', 'text-primary/40 border-transparent hover:text-primary/70': activeTab !== 'gejala' }"
                class="px-6 py-3 text-sm font-bold border-b-2 transition-all rounded-t-lg whitespace-nowrap">
                Gejala (Symptoms)
            </button>
            <button @click="activeTab = 'strategi'" 
                :class="{ 'text-primary border-primary bg-primary/5': activeTab === 'strategi', 'text-primary/40 border-transparent hover:text-primary/70': activeTab !== 'strategi' }"
                class="px-6 py-3 text-sm font-bold border-b-2 transition-all rounded-t-lg whitespace-nowrap">
                Strategi (Results)
            </button>
            <button @click="activeTab = 'aturan'" 
                :class="{ 'text-primary border-primary bg-primary/5': activeTab === 'aturan', 'text-primary/40 border-transparent hover:text-primary/70': activeTab !== 'aturan' }"
                class="px-6 py-3 text-sm font-bold border-b-2 transition-all rounded-t-lg whitespace-nowrap">
                Basis Aturan (Rules)
            </button>
        </div>

        <!-- Tab 1: Gejala -->
        <div x-show="activeTab === 'gejala'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
            <div class="bg-white border border-primary/5 rounded-2xl p-6 shadow-sm">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-serif font-bold text-primary">Daftar Gejala</h3>
                    <button type="button" onclick="document.getElementById('addSymptomModal').showModal()" class="bg-primary hover:bg-primary/90 text-white px-5 py-2.5 rounded-xl text-sm transition-all shadow-lg shadow-primary/20 flex items-center gap-2 font-medium">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Tambah Gejala
                    </button>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="text-primary/50 text-xs uppercase tracking-wider border-b border-primary/10">
                                <th class="p-4 w-24">Kode</th>
                                <th class="p-4">Deskripsi Gejala</th>
                                <th class="p-4 w-48">Kategori</th>
                                <th class="p-4 w-32 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-primary/5 text-sm">
                            @foreach($symptoms as $symptom)
                            <tr class="group hover:bg-primary/5 transition-colors">
                                <td class="p-4 font-mono font-bold text-primary">{{ $symptom->code }}</td>
                                <td class="p-4 text-primary/80">{{ $symptom->description }}</td>
                                <td class="p-4">
                                    <span class="px-3 py-1 bg-primary/5 rounded-full text-xs font-bold text-primary/70 border border-primary/10">{{ $symptom->category ?? 'Umum' }}</span>
                                </td>
                                <td class="p-4 flex justify-center gap-2">
                                    <button onclick="editSymptom('{{ $symptom->id }}', '{{ $symptom->code }}', '{{ addslashes($symptom->description) }}', '{{ $symptom->category }}')" class="p-2 bg-yellow-500/10 text-yellow-600 rounded-lg hover:bg-yellow-500/20 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    </button>
                                    <form action="{{ route('admin.knowledge.symptom.destroy', $symptom->id) }}" method="POST" onsubmit="return confirm('Hapus gejala ini? Aturan terkait juga akan dihapus.');" class="inline">
                                        @csrf @method('DELETE')
                                        <button class="p-2 bg-red-500/10 text-red-600 rounded-lg hover:bg-red-500/20 transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Tab 2: Strategi -->
        <div x-show="activeTab === 'strategi'" style="display: none;" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
            <div class="bg-white border border-primary/5 rounded-2xl p-6 shadow-sm">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-serif font-bold text-primary">Daftar Strategi (Hasil Analisis)</h3>
                    <button type="button" onclick="document.getElementById('addStrategyModal').showModal()" class="bg-secondary hover:bg-secondary/90 text-white px-5 py-2.5 rounded-xl text-sm transition-all shadow-lg shadow-secondary/20 flex items-center gap-2 font-medium">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Tambah Strategi
                    </button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($strategies as $strategy)
                    <div class="p-5 bg-surface border border-primary/5 rounded-xl group hover:border-secondary/50 transition-all hover:shadow-md">
                        <div class="flex justify-between items-start mb-3">
                            <span class="text-xs font-mono font-bold text-secondary bg-secondary/10 px-2 py-1 rounded-md border border-secondary/20">{{ $strategy->code }}</span>
                            <div class="flex gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                <button onclick="editStrategy('{{ $strategy->id }}', '{{ $strategy->code }}', '{{ addslashes($strategy->title) }}')" class="p-1 text-yellow-600 hover:bg-yellow-50 rounded">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </button>
                                <form action="{{ route('admin.knowledge.strategy.destroy', $strategy->id) }}" method="POST" onsubmit="return confirm('Hapus strategi ini?');">
                                    @csrf @method('DELETE')
                                    <button class="p-1 text-red-600 hover:bg-red-50 rounded">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                        <h4 class="text-primary font-bold text-lg mb-2">{{ $strategy->title }}</h4>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Tab 3: Aturan -->
        <div x-show="activeTab === 'aturan'" style="display: none;" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
            <div class="bg-white border border-primary/5 rounded-2xl p-6 shadow-sm">
                 <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-serif font-bold text-primary">Basis Aturan (Rules)</h3>
                    <button type="button" onclick="openAddRuleModal()" class="bg-[#2C3E2E] hover:bg-[#2C3E2E]/90 text-white px-5 py-2.5 rounded-xl text-sm transition-all shadow-lg shadow-[#2C3E2E]/20 flex items-center gap-2 font-medium">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Tambah Aturan
                    </button>
                </div>
                
                <div class="space-y-6">
                    @foreach($rules as $symptomId => $relatedRules)
                        @php $symptom = $symptoms->firstWhere('id', $symptomId); @endphp
                        @if($symptom)
                        <div class="bg-surface rounded-xl p-5 border border-primary/5 relative overflow-hidden">
                            <div class="absolute top-0 left-0 w-1 h-full bg-primary/20"></div>
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex items-start gap-4">
                                    <span class="text-primary font-mono text-sm font-bold bg-white px-2 py-1 rounded border border-primary/10">{{ $symptom->code }}</span>
                                    <span class="text-primary font-medium mt-1">{{ $symptom->description }}</span>
                                </div>
                                <button onclick="openAddRuleModal('{{ $symptom->id }}')" class="flex items-center gap-2 bg-[#2C3E2E] hover:bg-[#2C3E2E]/90 text-white border border-transparent px-3 py-1.5 rounded-lg text-xs font-bold transition-all hover:shadow-sm">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                    Tambah Hubungan
                                </button>
                            </div>
                            <div class="ml-0 md:ml-12 space-y-2">
                                @foreach($relatedRules as $rule)
                                <div class="flex items-center gap-4 bg-white p-3 rounded-lg border border-primary/5 hover:border-secondary/30 transition-colors shadow-sm">
                                    <span class="text-primary/40 text-xs font-bold uppercase tracking-wider">JIKA ya MAKA</span>
                                    <span class="text-secondary font-mono text-sm font-bold">{{ $rule->strategy->code }}</span>
                                    <span class="text-primary/70 text-sm flex-1 truncate">{{ $rule->strategy->title }}</span>
                                    
                                    <form action="{{ route('admin.knowledge.rule.update', $rule->id) }}" method="POST" class="flex items-center gap-2 bg-gray-50 p-1 rounded-lg border border-gray-100">
                                        @csrf @method('PATCH')
                                        <label class="text-[10px] text-primary/50 font-bold uppercase pl-1">CF:</label>
                                        <input type="number" step="0.1" min="0" max="1" name="cf" value="{{ $rule->cf }}" 
                                            class="w-14 bg-white border border-primary/10 rounded px-2 py-1 text-sm text-center text-primary font-bold focus:border-secondary focus:ring-1 focus:ring-secondary focus:outline-none">
                                        <button class="p-1.5 text-green-600 hover:bg-green-100 rounded-md transition-colors" title="Simpan Perubahan">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.knowledge.rule.destroy', $rule->id) }}" method="POST" onsubmit="return confirm('Hapus aturan ini?');">
                                        @csrf @method('DELETE')
                                        <button class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-colors" title="Hapus">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        </button>
                                    </form>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah/Edit Gejala -->
<dialog id="addSymptomModal" class="modal bg-black/40 backdrop-blur-sm fixed inset-0 w-full h-full z-50 hidden open:flex items-center justify-center p-4">
    <div class="bg-white border border-primary/5 rounded-2xl w-full max-w-lg shadow-2xl p-8 transform scale-100 transition-all">
        <h3 class="text-2xl font-serif font-bold text-primary mb-6">Tambah Gejala Baru</h3>
        <form action="{{ route('admin.knowledge.symptom.store') }}" method="POST">
            @csrf
            <div class="space-y-5">
                <div>
                    <label class="block text-sm font-bold text-primary/70 mb-2">Kode Gejala</label>
                    <input type="text" name="code" placeholder="G01" class="w-full bg-surface border border-primary/10 rounded-xl p-3 text-primary focus:border-secondary focus:ring-secondary focus:outline-none placeholder-primary/30 transition-all" required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-primary/70 mb-2">Deskripsi</label>
                    <textarea name="description" rows="3" class="w-full bg-surface border border-primary/10 rounded-xl p-3 text-primary focus:border-secondary focus:ring-secondary focus:outline-none placeholder-primary/30 transition-all" required></textarea>
                </div>
                <div>
                    <label class="block text-sm font-bold text-primary/70 mb-2">Kategori</label>
                    <input type="text" name="category" placeholder="Umum" class="w-full bg-surface border border-primary/10 rounded-xl p-3 text-primary focus:border-secondary focus:ring-secondary focus:outline-none placeholder-primary/30 transition-all" required>
                </div>
                <div class="flex justify-end gap-3 mt-8 pt-4 border-t border-primary/5">
                    <button type="button" onclick="document.getElementById('addSymptomModal').close()" class="px-5 py-2.5 text-primary/60 hover:text-primary transition font-medium">Batal</button>
                    <button type="submit" class="px-6 py-2.5 bg-primary hover:bg-primary/90 text-white rounded-xl transition font-bold shadow-lg shadow-primary/20">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</dialog>

<!-- Modal Edit Gejala (Dynamic via JS) -->
<dialog id="editSymptomModal" class="modal bg-black/40 backdrop-blur-sm fixed inset-0 w-full h-full z-50 hidden open:flex items-center justify-center p-4">
    <div class="bg-white border border-primary/5 rounded-2xl w-full max-w-lg shadow-2xl p-8">
        <h3 class="text-2xl font-serif font-bold text-primary mb-6">Edit Gejala</h3>
        <form id="editSymptomForm" method="POST">
            @csrf @method('PUT')
            <div class="space-y-5">
                <div>
                    <label class="block text-sm font-bold text-primary/70 mb-2">Kode Gejala</label>
                    <input type="text" name="code" id="editSymCode" class="w-full bg-surface border border-primary/10 rounded-xl p-3 text-primary focus:border-secondary focus:ring-secondary focus:outline-none" required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-primary/70 mb-2">Deskripsi</label>
                    <textarea name="description" id="editSymDesc" rows="3" class="w-full bg-surface border border-primary/10 rounded-xl p-3 text-primary focus:border-secondary focus:ring-secondary focus:outline-none" required></textarea>
                </div>
                <div>
                    <label class="block text-sm font-bold text-primary/70 mb-2">Kategori</label>
                    <input type="text" name="category" id="editSymCat" class="w-full bg-surface border border-primary/10 rounded-xl p-3 text-primary focus:border-secondary focus:ring-secondary focus:outline-none" required>
                </div>
                <div class="flex justify-end gap-3 mt-8 pt-4 border-t border-primary/5">
                    <button type="button" onclick="document.getElementById('editSymptomModal').close()" class="px-5 py-2.5 text-primary/60 hover:text-primary transition font-medium">Batal</button>
                    <button type="submit" class="px-6 py-2.5 bg-primary hover:bg-primary/90 text-white rounded-xl transition font-bold shadow-lg shadow-primary/20">Update</button>
                </div>
            </div>
        </form>
    </div>
</dialog>

<!-- Modal Tambah Strategi -->
<dialog id="addStrategyModal" class="modal bg-black/40 backdrop-blur-sm fixed inset-0 w-full h-full z-50 hidden open:flex items-center justify-center p-4">
    <div class="bg-white border border-primary/5 rounded-2xl w-full max-w-lg shadow-2xl p-8">
        <h3 class="text-2xl font-serif font-bold text-primary mb-6">Tambah Strategi Baru</h3>
        <form action="{{ route('admin.knowledge.strategy.store') }}" method="POST">
            @csrf
            <div class="space-y-5">
                <div>
                    <label class="block text-sm font-bold text-primary/70 mb-2">Kode</label>
                    <input type="text" name="code" placeholder="S01" class="w-full bg-surface border border-primary/10 rounded-xl p-3 text-primary focus:border-secondary focus:ring-secondary focus:outline-none placeholder-primary/30" required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-primary/70 mb-2">Judul Strategi</label>
                    <input type="text" name="title" class="w-full bg-surface border border-primary/10 rounded-xl p-3 text-primary focus:border-secondary focus:ring-secondary focus:outline-none placeholder-primary/30" required>
                </div>
                <div class="flex justify-end gap-3 mt-8 pt-4 border-t border-primary/5">
                    <button type="button" onclick="document.getElementById('addStrategyModal').close()" class="px-5 py-2.5 text-primary/60 hover:text-primary transition font-medium">Batal</button>
                    <button type="submit" class="px-6 py-2.5 bg-secondary hover:bg-secondary/90 text-white rounded-xl transition font-bold shadow-lg shadow-secondary/20">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</dialog>

<!-- Modal Edit Strategi -->
<dialog id="editStrategyModal" class="modal bg-black/40 backdrop-blur-sm fixed inset-0 w-full h-full z-50 hidden open:flex items-center justify-center p-4">
    <div class="bg-white border border-primary/5 rounded-2xl w-full max-w-lg shadow-2xl p-8">
        <h3 class="text-2xl font-serif font-bold text-primary mb-6">Edit Strategi</h3>
        <form id="editStrategyForm" method="POST">
            @csrf @method('PUT')
            <div class="space-y-5">
                <div>
                    <label class="block text-sm font-bold text-primary/70 mb-2">Kode</label>
                    <input type="text" name="code" id="editStratCode" class="w-full bg-surface border border-primary/10 rounded-xl p-3 text-primary focus:border-secondary focus:ring-secondary focus:outline-none" required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-primary/70 mb-2">Judul Strategi</label>
                    <input type="text" name="title" id="editStratTitle" class="w-full bg-surface border border-primary/10 rounded-xl p-3 text-primary focus:border-secondary focus:ring-secondary focus:outline-none" required>
                </div>
                <div class="flex justify-end gap-3 mt-8 pt-4 border-t border-primary/5">
                    <button type="button" onclick="document.getElementById('editStrategyModal').close()" class="px-5 py-2.5 text-primary/60 hover:text-primary transition font-medium">Batal</button>
                    <button type="submit" class="px-6 py-2.5 bg-secondary hover:bg-secondary/90 text-white rounded-xl transition font-bold shadow-lg shadow-secondary/20">Update</button>
                </div>
            </div>
        </form>
    </div>
</dialog>

<!-- Modal Tambah Rule -->
<dialog id="addRuleModal" class="modal bg-black/40 backdrop-blur-sm fixed inset-0 w-full h-full z-50 hidden open:flex items-center justify-center p-4">
    <div class="bg-white border border-primary/5 rounded-2xl w-full max-w-lg shadow-2xl p-8">
        <h3 class="text-2xl font-serif font-bold text-primary mb-6">Tambah Aturan Baru</h3>
        <form action="{{ route('admin.knowledge.rule.store') }}" method="POST">
            @csrf
            <div class="space-y-5">
                <div>
                    <label class="block text-sm font-bold text-primary/70 mb-2">Pilih Gejala</label>
                    <select name="symptom_id" id="addRuleSymptomId" class="w-full bg-surface border border-primary/10 rounded-xl p-3 text-primary focus:border-accent focus:ring-accent focus:outline-none appearance-none">
                        @foreach($symptoms as $s)
                            <option value="{{ $s->id }}">{{ $s->code }} - {{ Str::limit($s->description, 50) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-primary/70 mb-2">Pilih Strategi</label>
                    <select name="strategy_id" class="w-full bg-surface border border-primary/10 rounded-xl p-3 text-primary focus:border-accent focus:ring-accent focus:outline-none appearance-none">
                        @foreach($strategies as $st)
                            <option value="{{ $st->id }}">{{ $st->code }} - {{ $st->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-primary/70 mb-2">Certainty Factor (0.0 - 1.0)</label>
                    <input type="number" step="0.1" min="0" max="1" name="cf" placeholder="0.8" class="w-full bg-surface border border-primary/10 rounded-xl p-3 text-primary focus:border-accent focus:ring-accent focus:outline-none placeholder-primary/30" required>
                </div>
                <div class="flex justify-end gap-3 mt-8 pt-4 border-t border-primary/5">
                    <button type="button" onclick="document.getElementById('addRuleModal').close()" class="px-5 py-2.5 text-primary/60 hover:text-primary transition font-medium">Batal</button>
                    <button type="submit" class="px-6 py-2.5 bg-[#2C3E2E] hover:bg-[#2C3E2E]/90 text-white rounded-xl transition font-bold shadow-lg shadow-[#2C3E2E]/20">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</dialog>

<script>
    function editSymptom(id, code, desc, cat) {
        document.getElementById('editSymCode').value = code;
        document.getElementById('editSymDesc').value = desc;
        document.getElementById('editSymCat').value = cat;
        document.getElementById('editSymptomForm').action = "/admin/knowledge/symptom/" + id;
        document.getElementById('editSymptomModal').showModal();
    }

    function editStrategy(id, code, title) {
        document.getElementById('editStratCode').value = code;
        document.getElementById('editStratTitle').value = title;
        document.getElementById('editStrategyForm').action = "/admin/knowledge/strategy/" + id;
        document.getElementById('editStrategyModal').showModal();
    }

    // Close modals on clicking outside
    document.querySelectorAll('dialog').forEach(dialog => {
        dialog.addEventListener('click', (event) => {
            if (event.target === dialog) {
                dialog.close();
            }
        });
    });
    function openAddRuleModal(symptomId = null) {
        const modal = document.getElementById('addRuleModal');
        const select = document.getElementById('addRuleSymptomId');
        
        if (symptomId) {
            select.value = symptomId;
        } else {
            select.selectedIndex = 0;
        }
        
        modal.showModal();
    }
</script>
@endsection
