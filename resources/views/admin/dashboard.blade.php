@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-3xl font-serif font-bold text-primary">Dashboard</h1>
            <p class="text-primary/60 mt-1">Selamat datang kembali, Admin.</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="text-sm text-primary/60">{{ date('l, d F Y') }}</span>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Analysis Card -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-primary/5 hover:border-primary/20 transition-colors group">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-bold text-primary/50 uppercase tracking-wider">Total Analisis</p>
                    <h3 class="text-4xl font-serif font-bold text-primary mt-2">{{ $totalAnalysis }}</h3>
                </div>
                <div class="p-3 bg-primary/5 rounded-lg group-hover:bg-primary/10 transition-colors text-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-primary/40">Total partisipasi pengguna</span>
            </div>
        </div>

        <!-- Total Strategy Card (NEW) -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-primary/5 hover:border-primary/20 transition-colors group">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-bold text-primary/50 uppercase tracking-wider">Total Strategi</p>
                    <h3 class="text-4xl font-serif font-bold text-primary mt-2">{{ $totalStrategies }}</h3>
                </div>
                <div class="p-3 bg-accent/10 rounded-lg group-hover:bg-accent/20 transition-colors text-accent">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-primary/40">Solusi yang tersedia</span>
            </div>
        </div>

        <!-- Total Rules Card -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-primary/5 hover:border-primary/20 transition-colors group">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-bold text-primary/50 uppercase tracking-wider">Total Aturan</p>
                    <h3 class="text-4xl font-serif font-bold text-primary mt-2">{{ $totalRules }}</h3>
                </div>
                <div class="p-3 bg-secondary/10 rounded-lg group-hover:bg-secondary/20 transition-colors text-secondary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-primary/40">Basis pengetahuan aktif</span>
            </div>
        </div>

        <!-- Total Symptoms Card -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-primary/5 hover:border-primary/20 transition-colors group">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-bold text-primary/50 uppercase tracking-wider">Total Gejala</p>
                    <h3 class="text-4xl font-serif font-bold text-primary mt-2">{{ $totalSymptoms }}</h3>
                </div>
                <div class="p-3 bg-surface/50 border border-primary/10 rounded-lg group-hover:bg-primary/5 transition-colors text-primary/60">
                     <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-primary/40">Indikator diagnosa</span>
            </div>
        </div>
    </div>

    <!-- Charts Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Strategy Distribution Chart -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-primary/5">
            <h3 class="text-xl font-serif font-bold text-primary mb-6">Distribusi Strategi</h3>
            <div class="relative h-96">
                <canvas id="strategyChart"></canvas>
            </div>
        </div>

        <!-- Trend Line Chart -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-primary/5 flex flex-col">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
                <h3 class="text-xl font-serif font-bold text-primary">Tren Analisis</h3>
                <div class="flex gap-2">
                    <select id="strategyFilter" class="bg-surface border border-primary/10 rounded-lg text-sm px-3 py-1 text-primary focus:outline-none focus:border-primary/30 max-w-[200px]">
                        <option value="all">Semua Strategi</option>
                        @foreach($strategies as $strategy)
                            <option value="{{ $strategy }}">{{ Str::limit($strategy, 20) }}</option>
                        @endforeach
                    </select>
                    <select id="trendFilter" class="bg-surface border border-primary/10 rounded-lg text-sm px-3 py-1 text-primary focus:outline-none focus:border-primary/30">
                        <option value="daily">Harian</option>
                        <option value="weekly">Mingguan</option>
                        <option value="monthly">Bulanan</option>
                        <option value="yearly">Tahunan</option>
                    </select>
                </div>
            </div>
            <div class="relative flex-1 min-h-[300px]">
                <canvas id="trendChart"></canvas>
            </div>
        </div>
    </div>

    <!-- BOTTOM SECTION: Latest Analysis Table -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-primary/5">
        <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
            <h3 class="text-xl font-serif font-bold text-primary">Riwayat Analisis Terkini</h3>
            
            <!-- Search Inside Table Header -->
            <div class="relative w-full sm:w-64">
                <input type="text" id="searchInput" placeholder="Cari strategi atau nama..." 
                    class="pl-10 pr-4 py-2 border border-primary/20 rounded-lg focus:outline-none focus:border-primary bg-surface w-full text-sm transition-all shadow-sm">
                <svg class="w-4 h-4 text-primary/40 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
        </div>
        
        <div id="tableContainer">
            @include('admin.partials.logs-table', ['logs' => $latestLogs])
        </div>
    </div>

    <!-- Details Modal -->
    <div id="detailModal" class="fixed inset-0 z-[100] flex items-center justify-center bg-black/50 invisible opacity-0 transition-all duration-300 backdrop-blur-sm">
        <div class="bg-white w-full max-w-4xl rounded-2xl shadow-2xl m-4 flex flex-col max-h-[90vh]">
            <div class="p-6 border-b border-primary/10 flex justify-between items-center bg-primary/5 rounded-t-2xl">
                <div>
                    <h3 class="text-xl font-serif font-bold text-primary">Detail Analisis</h3>
                    <p class="text-sm text-primary/60 mt-1">Strategi Utama: <span id="modalStrategy" class="font-bold text-primary"></span> (<span id="modalScore" class="text-secondary font-bold"></span>%)</p>
                </div>
                <button onclick="closeModal()" class="text-primary/40 hover:text-primary transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            
            <div class="p-8 overflow-y-auto custom-scrollbar">
                <!-- User Info Section -->
                <div class="mb-10 bg-surface/30 p-8 rounded-3xl border border-primary/5">
                    <h4 class="font-bold text-primary mb-6 text-sm uppercase tracking-widest border-b border-primary/10 pb-4 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        Identitas Pengguna & Bisnis
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-y-8 gap-x-12 text-sm">
                        <div class="group">
                           <span class="block text-primary/50 text-xs mb-2 uppercase tracking-wide font-semibold">Nama Lengkap</span>
                           <span id="modalUserName" class="font-serif font-bold text-primary text-lg block border-l-2 border-secondary pl-3">-</span>
                        </div>
                        <div class="group">
                           <span class="block text-primary/50 text-xs mb-2 uppercase tracking-wide font-semibold">Produk / Brand</span>
                           <span id="modalProductName" class="font-serif font-bold text-primary text-lg block border-l-2 border-secondary pl-3">-</span>
                        </div>
                        <div class="group">
                           <span class="block text-primary/50 text-xs mb-2 uppercase tracking-wide font-semibold">Perusahaan</span>
                           <span id="modalCompany" class="font-medium text-primary text-base block pl-3">-</span>
                        </div>
                        <div class="group">
                           <span class="block text-primary/50 text-xs mb-2 uppercase tracking-wide font-semibold">Email</span>
                           <a id="modalEmailLink" href="#" class="font-medium text-primary hover:text-secondary transition-colors block pl-3 flex items-center gap-2">
                               <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                               <span>-</span>
                           </a>
                        </div>
                        <div class="group">
                           <span class="block text-primary/50 text-xs mb-2 uppercase tracking-wide font-semibold">WhatsApp</span>
                           <a id="modalPhoneLink" href="#" target="_blank" class="font-medium text-primary hover:text-secondary transition-colors block pl-3 flex items-center gap-2">
                               <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                               <span>-</span>
                           </a>
                        </div>
                        <div class="group">
                           <span class="block text-primary/50 text-xs mb-2 uppercase tracking-wide font-semibold">Jabatan</span>
                           <span id="modalRole" class="font-medium text-primary text-base block pl-3">-</span>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
                    <!-- Left: Top 5 Results -->
                    <div>
                        <h4 class="text-lg font-serif font-bold text-primary mb-6 border-b border-primary/10 pb-3 flex items-center justify-between">
                            <span>Top 5 Rekomendasi</span>
                            <span class="text-xs font-sans font-normal bg-primary/10 px-2 py-1 rounded text-primary/70">Score Analysis</span>
                        </h4>
                        <div id="modalResultsList" class="space-y-6">
                            <!-- JS populated -->
                        </div>
                    </div>
    
                    <!-- Right: Inputs -->
                    <div>
                        <h4 class="text-lg font-serif font-bold text-primary mb-6 border-b border-primary/10 pb-3 flex items-center justify-between">
                            <span>Detail Input Pengguna</span>
                            <span class="text-xs font-sans font-normal bg-primary/10 px-2 py-1 rounded text-primary/70">Review Jawaban</span>
                        </h4>
                        <div class="max-h-[500px] overflow-y-auto pr-2 custom-scrollbar">
                            <table class="w-full text-sm border-separate border-spacing-y-2">
                                <tbody id="modalInputsBody">
                                    <!-- JS populated -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="p-4 border-t border-primary/10 text-right bg-gray-50 rounded-b-2xl">
                <button onclick="closeModal()" class="bg-primary text-white px-6 py-2 rounded-lg hover:bg-primary/90 transition-colors text-sm font-bold">Tutup</button>
            </div>
        </div>
    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Chart Logic
        document.addEventListener('DOMContentLoaded', function() {
            // Data from Controller
            const strategyData = @json($strategyStats);
            const rawDailyData = @json($dailyStats);
            const rawWeeklyData = @json($weeklyStats);
            const rawMonthlyData = @json($monthlyStats);
            const rawYearlyData = @json($yearlyStats);

            // Chart Instances
            let trendChart = null;

            function processChartData(period, selectedStrategy) {
                let rawData, timeKey;
                
                switch(period) {
                    case 'weekly':
                        rawData = rawWeeklyData;
                        timeKey = 'week';
                        break;
                    case 'monthly':
                        rawData = rawMonthlyData;
                        timeKey = 'month';
                        break;
                    case 'yearly':
                        rawData = rawYearlyData;
                        timeKey = 'year';
                        break;
                    default: // daily
                        rawData = rawDailyData;
                        timeKey = 'date';
                }
                
                // Get unique periods sorted
                const allPeriods = [...new Set(rawData.map(item => item[timeKey]))].sort();
                
                // Map data to period totals based on filter
                const dataCounts = allPeriods.map(period => {
                    // Filter matching records for this specific period
                    const periodRecords = rawData.filter(r => r[timeKey] === period);
                    
                    if (selectedStrategy === 'all') {
                        // Sum up all totals for this period
                        return periodRecords.reduce((sum, r) => sum + r.total, 0);
                    } else {
                        // Find specific strategy record or return 0
                        const record = periodRecords.find(r => r.top_strategy === selectedStrategy);
                        return record ? record.total : 0;
                    }
                });

                return { labels: allPeriods, data: dataCounts };
            }

            function initTrendChart(period, strategy) {
                const ctxTrend = document.getElementById('trendChart').getContext('2d');
                const chartData = processChartData(period, strategy);

                if (trendChart) {
                    trendChart.destroy();
                }

                trendChart = new Chart(ctxTrend, {
                    type: 'line',
                    data: {
                        labels: chartData.labels,
                        datasets: [{
                            label: 'Jumlah Analisis',
                            data: chartData.data,
                            borderColor: '#1e3a8a',
                            backgroundColor: 'rgba(30, 58, 138, 0.1)',
                            borderWidth: 2,
                            tension: 0.4,
                            fill: true,
                            pointBackgroundColor: '#fff',
                            pointBorderColor: '#1e3a8a',
                            pointHoverBackgroundColor: '#1e3a8a',
                            pointHoverBorderColor: '#fff',
                            pointRadius: 4,
                            pointHoverRadius: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    title: function(context) {
                                        return context[0].label; // Show full date/month
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                suggestedMax: 10,
                                ticks: {
                                    stepSize: 1,
                                    precision: 0
                                },
                                grid: { color: 'rgba(0,0,0,0.05)' }
                            },
                            x: {
                                grid: { display: false },
                                ticks: {
                                    maxRotation: 45,
                                    minRotation: 45
                                }
                            }
                        }
                    }
                });
            }

            // Initialize default
            let currentPeriod = 'daily';
            let currentStrategy = 'all';
            initTrendChart(currentPeriod, currentStrategy);

            // Listen for filter changes
            document.getElementById('trendFilter').addEventListener('change', function(e) {
                currentPeriod = e.target.value;
                initTrendChart(currentPeriod, currentStrategy);
            });

            document.getElementById('strategyFilter').addEventListener('change', function(e) {
                currentStrategy = e.target.value;
                initTrendChart(currentPeriod, currentStrategy);
            });

            // Donut Chart logic
            const ctx = document.getElementById('strategyChart').getContext('2d');
            
            // Revert strict truncation, use simple map
            const labels = strategyData.map(item => item.top_strategy);
            const counts = strategyData.map(item => item.total);
            const colors = ['#2C3E2E', '#E6A473', '#A5B5AB', '#7A8C7A', '#D4A373', '#4A5D4A', '#8F9E8F', '#C27C4E', '#5C6E5C', '#E0B591'];

            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: labels,
                    datasets: [{
                        data: counts,
                        backgroundColor: colors,
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            align: 'center',
                            labels: {
                                usePointStyle: true,
                                padding: 20,
                                font: {
                                    size: 11
                                }
                            }
                        }
                    },
                    layout: {
                        padding: 10
                    }
                }
            });
        });

        // Modal Logic
        function showDetails(id) {
            const inputs = JSON.parse(document.getElementById(`data-inputs-${id}`).value);
            const results = JSON.parse(document.getElementById(`data-results-${id}`).value || '[]');
            const user = JSON.parse(document.getElementById(`data-user-${id}`).value || '{}');
            const strategy = document.getElementById(`data-strategy-${id}`).value;
            const score = document.getElementById(`data-score-${id}`).value;

            document.getElementById('modalStrategy').textContent = strategy;
            document.getElementById('modalScore').textContent = score;

            // Populate User Info
            document.getElementById('modalUserName').textContent = user.name || '-';
            document.getElementById('modalProductName').textContent = user.product || '-';
            document.getElementById('modalCompany').textContent = user.company || '-';
            document.getElementById('modalRole').textContent = user.role || '-';
            
            const emailLink = document.getElementById('modalEmailLink');
            const emailText = user.email || '-';
            emailLink.textContent = emailText;
            emailLink.href = user.email ? `mailto:${user.email}` : '#';

            const phoneLink = document.getElementById('modalPhoneLink');
            const phoneText = user.phone || '-';
            phoneLink.textContent = phoneText;
            phoneLink.href = user.phone ? `https://wa.me/${user.phone.replace(/[^0-9]/g, '')}` : '#';

            // Populate Results (Top 5)
            const resultsContainer = document.getElementById('modalResultsList');
            resultsContainer.innerHTML = '';
            
            if (results.length > 0) {
                results.forEach((res, index) => {
                    const isTop = index === 0;
                    // ... (rest of loop logic) ... 
                    const barColor = isTop ? 'bg-secondary' : 'bg-primary/40';
                    const textColor = isTop ? 'text-secondary font-bold' : 'text-primary/70';
                    
                    const item = document.createElement('div');
                    item.innerHTML = `
                        <div class="mb-1 flex justify-between text-sm">
                            <span class="${isTop ? 'font-bold text-primary' : 'text-primary/80'}">${index + 1}. ${res.title}</span>
                            <span class="${textColor}">${res.score}%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="${barColor} h-2 rounded-full" style="width: ${res.score}%"></div>
                        </div>
                    `;
                    resultsContainer.appendChild(item);
                });
            } else {
                resultsContainer.innerHTML = '<p class="text-sm text-primary/60 italic">Data detail hasil tidak tersedia untuk log ini.</p>';
            }

            const tbody = document.getElementById('modalInputsBody');
            tbody.innerHTML = '';
            
            for (const [question, answer] of Object.entries(inputs)) {
                if(answer != 0) {
                    const tr = document.createElement('tr');
                    tr.className = 'group transition-colors';
                    tr.innerHTML = `
                        <td class="p-3 bg-primary/5 rounded-l-xl font-medium text-primary/80 align-middle w-2/3 border border-transparent group-hover:bg-primary/10 transition-colors">
                            ${question}
                        </td>
                        <td class="p-3 bg-surface border border-primary/5 rounded-r-xl font-bold text-center text-primary shadow-sm align-middle group-hover:border-primary/20 transition-colors">
                            ${answer}
                        </td>
                    `;
                    tbody.appendChild(tr);
                }
            }

            const modal = document.getElementById('detailModal');
            modal.classList.remove('invisible', 'opacity-0');
        }

        function closeModal() {
            const modal = document.getElementById('detailModal');
            modal.classList.add('invisible', 'opacity-0');
        }
        
        // Close on escape
        document.addEventListener('keydown', function(event) {
            if (event.key === "Escape") {
                closeModal();
            }
        });
        
        // Close on click outside
        document.getElementById('detailModal').addEventListener('click', function(event) {
            if (event.target === this) {
                closeModal();
            }
        });
    </script>
</div>
@endsection
