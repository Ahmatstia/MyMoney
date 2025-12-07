<x-app-layout>
    <div class="min-h-screen bg-gradient-to-b from-slate-950 via-slate-900 to-slate-950 text-white">
        
        <!-- Animated Background -->
        <div class="fixed inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-20 right-20 w-96 h-96 bg-emerald-500/10 rounded-full blur-3xl animate-pulse"></div>
            <div class="absolute bottom-20 left-20 w-96 h-96 bg-blue-500/10 rounded-full blur-3xl animate-pulse" style="animation-delay: 1s;"></div>
        </div>

        <!-- Grid Background -->
        <div class="fixed inset-0 bg-[linear-gradient(rgba(255,255,255,0.02)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.02)_1px,transparent_1px)] bg-[size:64px_64px] opacity-20 pointer-events-none"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
            
            <!-- Header -->
            <div class="flex items-center justify-between mb-6 sm:mb-8">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold mb-1">Detail Budget</h1>
                    <p class="text-gray-500 text-xs sm:text-sm">Monitor detail anggaran {{ $budget->kategori }}</p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('budget.edit', $budget) }}" 
                       class="bg-yellow-500/20 hover:bg-yellow-500/30 border border-yellow-500/30 text-yellow-400 p-2 sm:px-4 sm:py-2 rounded-xl transition-all duration-300 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        <span class="hidden sm:inline text-sm font-medium">Edit</span>
                    </a>
                    <a href="{{ route('budget.index') }}" 
                       class="bg-white/10 hover:bg-white/20 border border-white/20 text-white p-2 sm:px-4 sm:py-2 rounded-xl transition-all duration-300 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        <span class="hidden sm:inline text-sm font-medium">Kembali</span>
                    </a>
                </div>
            </div>

            <!-- Budget Overview -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
                <!-- Left Column: Budget Details -->
                <div class="lg:col-span-2">
                    <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-6">
                        <!-- Budget Header -->
                        <div class="flex items-center justify-between mb-6">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 {{ $budget->warna ?? 'bg-blue-500/20' }} rounded-xl flex items-center justify-center">
                                    <svg class="w-6 h-6 {{ $budget->warna ? str_replace('bg-', 'text-', $budget->warna) : 'text-blue-400' }}" 
                                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="text-xl font-bold">{{ $budget->kategori }}</h2>
                                    <p class="text-sm text-gray-400">
                                        {{ \Carbon\Carbon::create($budget->tahun, $budget->bulan, 1)->translatedFormat('F Y') }}
                                    </p>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-2xl font-bold {{ $budget->persentase >= 100 ? 'text-red-400' : ($budget->persentase >= 80 ? 'text-yellow-400' : 'text-emerald-400') }}">
                                    {{ number_format($budget->persentase, 1) }}%
                                </div>
                                <div class="text-xs text-gray-400">Progress</div>
                            </div>
                        </div>

                        <!-- Progress Bar -->
                        <div class="mb-8">
                            <div class="w-full bg-gray-800 rounded-full h-3 mb-2">
                                <div class="h-3 rounded-full {{ $budget->persentase >= 100 ? 'bg-red-500' : ($budget->persentase >= 80 ? 'bg-yellow-500' : 'bg-emerald-500') }}"
                                     style="width: {{ min($budget->persentase, 100) }}%">
                                </div>
                            </div>
                            <div class="flex justify-between text-sm text-gray-400">
                                <span>0%</span>
                                <span>100%</span>
                            </div>
                        </div>

                        <!-- Budget Stats -->
                        <div class="grid grid-cols-3 gap-4 mb-6">
                            <div class="bg-black/20 rounded-xl p-4 text-center">
                                <p class="text-sm text-gray-400 mb-1">Total Budget</p>
                                <p class="text-lg font-bold">Rp {{ number_format($budget->jumlah,0,',','.') }}</p>
                            </div>
                            <div class="bg-black/20 rounded-xl p-4 text-center">
                                <p class="text-sm text-gray-400 mb-1">Terpakai</p>
                                <p class="text-lg font-bold {{ $budget->terpakai > $budget->jumlah ? 'text-red-400' : 'text-white' }}">
                                    Rp {{ number_format($budget->terpakai,0,',','.') }}
                                </p>
                            </div>
                            <div class="bg-black/20 rounded-xl p-4 text-center">
                                <p class="text-sm text-gray-400 mb-1">Sisa</p>
                                <p class="text-lg font-bold {{ $budget->sisa >= 0 ? 'text-emerald-400' : 'text-red-400' }}">
                                    Rp {{ number_format($budget->sisa,0,',','.') }}
                                </p>
                            </div>
                        </div>

                        <!-- Deskripsi -->
                        @if($budget->deskripsi)
                            <div class="mb-6">
                                <h3 class="text-sm font-semibold text-gray-300 mb-2">Deskripsi</h3>
                                <div class="bg-black/20 rounded-lg p-4">
                                    <p class="text-gray-300">{{ $budget->deskripsi }}</p>
                                </div>
                            </div>
                        @endif

                        <!-- Status -->
                        <div class="flex items-center justify-between p-4 rounded-lg {{ $budget->persentase >= 100 ? 'bg-red-500/10 border border-red-500/20' : ($budget->persentase >= 80 ? 'bg-yellow-500/10 border border-yellow-500/20' : 'bg-emerald-500/10 border border-emerald-500/20') }}">
                            <div class="flex items-center gap-3">
                                @if($budget->persentase >= 100)
                                    <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span class="font-medium text-red-400">Over Budget</span>
                                @elseif($budget->persentase >= 80)
                                    <svg class="w-5 h-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                                    </svg>
                                    <span class="font-medium text-yellow-400">Warning</span>
                                @else
                                    <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span class="font-medium text-emerald-400">Aman</span>
                                @endif
                            </div>
                            <div class="text-sm text-gray-400">
                                {{ number_format($budget->sisa,0,',','.') > 0 ? 'Rp ' . number_format($budget->sisa,0,',','.') . ' tersisa' : 'Defisit Rp ' . number_format(abs($budget->sisa),0,',','.') }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Transactions -->
                <div>
                    <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-6 h-full">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="font-semibold">Transaksi Terbaru</h3>
                            <span class="text-xs text-gray-400 bg-black/30 px-2 py-1 rounded">
                                {{ $transactions->count() }} transaksi
                            </span>
                        </div>

                        @if($transactions->count() > 0)
                            <div class="space-y-4 max-h-[400px] overflow-y-auto pr-2">
                                @foreach($transactions as $transaction)
                                    <div class="bg-black/20 rounded-lg p-3 hover:bg-black/30 transition">
                                        <div class="flex justify-between items-start mb-1">
                                            <div>
                                                <p class="text-sm font-medium">{{ $transaction->deskripsi ?: 'Transaksi' }}</p>
                                                <p class="text-xs text-gray-400">
                                                    {{ \Carbon\Carbon::parse($transaction->tanggal)->format('d M Y') }}
                                                </p>
                                            </div>
                                            <p class="text-sm font-bold text-red-400">
                                                -Rp {{ number_format($transaction->nominal,0,',','.') }}
                                            </p>
                                        </div>
                                        @if($transaction->tags)
                                            <div class="flex flex-wrap gap-1 mt-2">
                                                <span class="text-xs bg-white/10 px-2 py-1 rounded">
                                                    {{ $transaction->kategori }}
                                                </span>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8">
                                <svg class="w-12 h-12 text-gray-500 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                                <p class="text-gray-400 text-sm">Belum ada transaksi untuk kategori ini.</p>
                                <p class="text-gray-500 text-xs mt-1">Transaksi akan muncul di sini.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Chart Section -->
            <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-6 mb-6">
                <h3 class="font-semibold mb-4">Trend Pengeluaran</h3>
                <div class="h-64">
                    <canvas id="budgetChart"></canvas>
                </div>
            </div>

            <!-- Delete Section -->
            <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="font-semibold text-red-400 mb-1">Hapus Budget</h3>
                        <p class="text-sm text-gray-400">
                            Budget yang dihapus tidak dapat dikembalikan. Transaksi tetap tersimpan.
                        </p>
                    </div>
                    <form action="{{ route('budget.destroy', $budget) }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit" 
                                onclick="return confirm('Yakin ingin menghapus budget {{ $budget->kategori }}?')"
                                class="bg-red-500/20 hover:bg-red-500/30 border border-red-500/30 text-red-400 px-6 py-2 rounded-xl text-sm font-medium transition">
                            Hapus Budget
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Budget Chart
            const ctx = document.getElementById('budgetChart');
            if (ctx) {
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: ['Minggu 1', 'Minggu 2', 'Minggu 3', 'Minggu 4'],
                        datasets: [{
                            label: 'Pengeluaran',
                            data: [
                                {{ $budget->terpakai * 0.25 }},
                                {{ $budget->terpakai * 0.5 }},
                                {{ $budget->terpakai * 0.75 }},
                                {{ $budget->terpakai }}
                            ],
                            borderColor: 'rgba(248, 113, 113, 1)',
                            backgroundColor: 'rgba(248, 113, 113, 0.1)',
                            tension: 0.4,
                            fill: true,
                        }, {
                            label: 'Target Budget',
                            data: [
                                {{ $budget->jumlah }},
                                {{ $budget->jumlah }},
                                {{ $budget->jumlah }},
                                {{ $budget->jumlah }}
                            ],
                            borderColor: 'rgba(52, 211, 153, 1)',
                            borderDash: [5, 5],
                            borderWidth: 1,
                            fill: false,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                labels: {
                                    color: '#9CA3AF'
                                }
                            }
                        },
                        scales: {
                            x: {
                                grid: { color: 'rgba(255, 255, 255, 0.05)' },
                                ticks: { color: '#9CA3AF' }
                            },
                            y: {
                                beginAtZero: true,
                                grid: { color: 'rgba(255, 255, 255, 0.05)' },
                                ticks: { 
                                    color: '#9CA3AF',
                                    callback: function(value) {
                                        return value >= 1000000 ? (value/1000000).toFixed(1) + 'M' : 
                                               value >= 1000 ? (value/1000).toFixed(0) + 'K' : value;
                                    }
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>
</x-app-layout>