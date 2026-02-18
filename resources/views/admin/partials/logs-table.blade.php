<div id="logs-content">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="text-xs font-bold text-primary/50 uppercase tracking-wider border-b border-primary/10">
                    <th class="pb-3 pl-4">Tanggal</th>
                    <th class="pb-3">Nama Pengguna</th>
                    <th class="pb-3">Strategi Puncak</th>
                    <th class="pb-3 text-center">Skor</th>
                    <th class="pb-3 pr-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm">
                @foreach($logs as $log)
                <tr class="border-b border-primary/5 last:border-0 hover:bg-primary/5 transition-colors group">
                    <td class="py-4 pl-4 font-medium text-primary">{{ $log->created_at->format('d M Y H:i') }}</td>
                    <td class="py-4 text-primary">
                        <div class="font-bold">{{ $log->user_name ?? 'Guest' }}</div>
                        @if($log->product_name)
                            <div class="text-xs text-primary/60">{{ $log->product_name }}</div>
                        @endif
                    </td>
                    <td class="py-4 text-primary/80">{{ $log->top_strategy }}</td>
                    <td class="py-4 text-center">
                        <span class="px-2 py-1 bg-secondary/10 text-secondary font-bold rounded-lg text-xs">{{ $log->top_score }}%</span>
                    </td>
                    <td class="py-4 pr-4 text-right">
                        <button onclick="showDetails({{ $log->id }})" class="text-primary/60 hover:text-primary transition-colors cursor-pointer flex items-center justify-end ml-auto">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                        <!-- Hidden data for modal -->
                        <textarea id="data-inputs-{{ $log->id }}" class="hidden">{{ json_encode($log->inputs) }}</textarea>
                        <textarea id="data-results-{{ $log->id }}" class="hidden">{{ json_encode($log->result_summary) }}</textarea>
                        <input type="hidden" id="data-strategy-{{ $log->id }}" value="{{ $log->top_strategy }}">
                        <input type="hidden" id="data-score-{{ $log->id }}" value="{{ $log->top_score }}">
                        <textarea id="data-user-{{ $log->id }}" class="hidden">{{ json_encode([
                            'name' => $log->user_name,
                            'email' => $log->email,
                            'phone' => $log->phone,
                            'company' => $log->company,
                            'role' => $log->role,
                            'product' => $log->product_name
                        ]) }}</textarea>
                    </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @if($logs->isEmpty())
                <div class="text-center py-12">
                    <p class="text-primary/40">Tidak ada data analisis ditemukan.</p>
                </div>
            @endif

            <!-- Pagination -->
            <div class="mt-8">
                {{ $logs->links() }}
            </div>
    </div>
</div>
