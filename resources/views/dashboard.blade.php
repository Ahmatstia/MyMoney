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

            <!-- Header - Minimalis -->
            <div class="flex items-center justify-between mb-6 sm:mb-8">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold mb-1">Dashboard</h1>
                    <p class="text-gray-500 text-xs sm:text-sm">Monitor keuangan Anda</p>
                </div>
                
                <div class="flex items-center gap-2">
                    <!-- Budget Button -->
                    <a href="{{ route('budget.index') }}" 
                       class="bg-emerald-500/20 hover:bg-emerald-500/30 border border-emerald-500/30 text-emerald-400 p-2 sm:px-4 sm:py-2 rounded-xl transition-all duration-300 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        <span class="hidden sm:inline text-sm font-medium">Budget</span>
                    </a>
                    
                    <!-- Transactions Button -->
                    <a href="{{ route('transactions.index') }}" 
                       class="bg-white/10 hover:bg-white/20 border border-white/20 text-white p-2 sm:px-4 sm:py-2 rounded-xl transition-all duration-300 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        <span class="hidden sm:inline text-sm font-medium">Transaksi</span>
                    </a>
                </div>
            </div>

            <!-- Stats Cards - Compact -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-6">
                
                <!-- Income -->
                <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-4 hover:bg-white/10 transition-all">
                    <div class="flex items-center gap-2 mb-2">
                        <div class="w-8 h-8 bg-emerald-500/20 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12"/>
                            </svg>
                        </div>
                        <span class="text-xs text-gray-400">Income</span>
                    </div>
                    <p class="text-lg sm:text-xl font-bold text-emerald-400">
                        @if($totalIncome >= 1000000000)
                            {{ number_format($totalIncome/1000000000, 2) }}B
                        @elseif($totalIncome >= 1000000)
                            {{ number_format($totalIncome/1000000, 1) }}M
                        @elseif($totalIncome >= 1000)
                            {{ number_format($totalIncome/1000, 1) }}K
                        @else
                            {{ number_format($totalIncome, 0) }}
                        @endif
                    </p>
                    <p class="text-xs text-gray-500 mt-1">Rp {{ number_format($totalIncome,0,',','.') }}</p>
                </div>

                <!-- Expense -->
                <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-4 hover:bg-white/10 transition-all">
                    <div class="flex items-center gap-2 mb-2">
                        <div class="w-8 h-8 bg-red-500/20 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6"/>
                            </svg>
                        </div>
                        <span class="text-xs text-gray-400">Expense</span>
                    </div>
                    <p class="text-lg sm:text-xl font-bold text-red-400">
                        @if($totalExpense >= 1000000000)
                            {{ number_format($totalExpense/1000000000, 2) }}B
                        @elseif($totalExpense >= 1000000)
                            {{ number_format($totalExpense/1000000, 1) }}M
                        @elseif($totalExpense >= 1000)
                            {{ number_format($totalExpense/1000, 1) }}K
                        @else
                            {{ number_format($totalExpense, 0) }}
                        @endif
                    </p>
                    <p class="text-xs text-gray-500 mt-1">Rp {{ number_format($totalExpense,0,',','.') }}</p>
                </div>

                <!-- Balance -->
                <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-4 hover:bg-white/10 transition-all col-span-2">
                    <div class="flex items-center gap-2 mb-2">
                        <div class="w-8 h-8 bg-blue-500/20 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <span class="text-xs text-gray-400">Balance</span>
                    </div>
                    @php
                        $balance = $totalIncome - $totalExpense;
                    @endphp
                    <p class="text-lg sm:text-xl font-bold {{ $balance >= 0 ? 'text-blue-400' : 'text-red-400' }}">
                        @if(abs($balance) >= 1000000000)
                            {{ number_format($balance/1000000000, 2) }}B
                        @elseif(abs($balance) >= 1000000)
                            {{ number_format($balance/1000000, 1) }}M
                        @elseif(abs($balance) >= 1000)
                            {{ number_format($balance/1000, 1) }}K
                        @else
                            {{ number_format($balance, 0) }}
                        @endif
                    </p>
                    <p class="text-xs text-gray-500 mt-1">Rp {{ number_format($balance,0,',','.') }}</p>
                </div>

            </div>

            <!-- Budget Overview Section -->
<div class="mb-6">
    <div class="flex justify-between items-center mb-3">
        <h2 class="text-lg font-semibold">Budget Overview</h2>
        <a href="{{ route('budget.index') }}" class="text-blue-400 text-sm hover:underline flex items-center gap-1">
            <span>Kelola Budget</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
            </svg>
        </a>
    </div>
    
    @if(isset($budgets) && $budgets->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($budgets->take(4) as $budget)
                <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-xl p-4 hover:bg-white/10 transition-all relative group">
                    <!-- Tooltip info -->
                    <div class="absolute -top-10 left-1/2 transform -translate-x-1/2 bg-slate-800 text-white text-xs px-3 py-2 rounded-lg opacity-0 group-hover:opacity-100 transition pointer-events-none whitespace-nowrap z-10">
                        Transaksi dengan kategori "{{ $budget->kategori }}" akan mengurangi budget ini
                        <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 translate-y-1/2 rotate-45 w-2 h-2 bg-slate-800"></div>
                    </div>
                    
                    <a href="{{ route('budget.show', $budget) }}" class="block">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <p class="text-sm font-medium">{{ $budget->kategori }}</p>
                                <p class="text-xs text-gray-400">
                                    Rp {{ number_format($budget->terpakai,0,',','.') }} / 
                                    Rp {{ number_format($budget->jumlah,0,',','.') }}
                                </p>
                            </div>
                            @php
                                $percentage = min(100, ($budget->terpakai / $budget->jumlah) * 100);
                            @endphp
                            <span class="text-xs px-2 py-1 rounded-full 
                                {{ $percentage >= 100 ? 'bg-red-500/20 text-red-400' : 
                                   ($percentage >= 80 ? 'bg-orange-500/20 text-orange-400' : 
                                   ($percentage >= 50 ? 'bg-yellow-500/20 text-yellow-400' : 'bg-green-500/20 text-green-400')) }}">
                                {{ number_format($percentage, 0) }}%
                            </span>
                        </div>
                        <div class="w-full bg-gray-800 rounded-full h-2 mb-1">
                            <div class="h-2 rounded-full 
                                {{ $percentage >= 100 ? 'bg-red-500' : 
                                   ($percentage >= 80 ? 'bg-orange-500' : 
                                   ($percentage >= 50 ? 'bg-yellow-500' : 'bg-green-500')) }}"
                                 style="width: {{ $percentage }}%">
                            </div>
                        </div>
                        <p class="text-xs text-gray-400 mt-2">
                            Sisa: Rp {{ number_format($budget->jumlah - $budget->terpakai, 0, ',', '.') }}
                        </p>
                        
                        <!-- Quick action untuk budget baru -->
                        @if($budget->terpakai == 0)
                        <div class="mt-3 pt-3 border-t border-white/10">
                            <a href="{{ route('transactions.create') }}?kategori={{ urlencode($budget->kategori) }}"
                               class="text-xs text-blue-400 hover:text-blue-300 flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                Tambah transaksi pertama
                            </a>
                        </div>
                        @endif
                    </a>
                </div>
            @endforeach
        </div>
        
        @if($budgets->count() > 4)
            <div class="mt-3 text-center">
                <a href="{{ route('budget.index') }}" class="text-blue-400 text-sm hover:underline">
                    + {{ $budgets->count() - 4 }} budget lainnya
                </a>
            </div>
        @endif
    @else
        <!-- Template placeholder dengan tutorial -->
        <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-6">
            <div class="text-center mb-6">
                <div class="w-16 h-16 mx-auto bg-emerald-500/20 rounded-full flex items-center justify-center mb-3">
                    <svg class="w-8 h-8 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold mb-2">Mulai Kelola Budget Anda</h3>
                <p class="text-gray-400 text-sm mb-4">
                    Buat budget untuk mengontrol pengeluaran bulanan Anda.
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="bg-black/20 rounded-xl p-4">
                    <div class="w-8 h-8 bg-blue-500/20 rounded-lg flex items-center justify-center mb-2">
                        <span class="text-blue-400 text-sm">1</span>
                    </div>
                    <p class="text-sm font-medium mb-1">Buat Budget</p>
                    <p class="text-xs text-gray-400">Tentukan kategori dan jumlah anggaran</p>
                </div>
                <div class="bg-black/20 rounded-xl p-4">
                    <div class="w-8 h-8 bg-blue-500/20 rounded-lg flex items-center justify-center mb-2">
                        <span class="text-blue-400 text-sm">2</span>
                    </div>
                    <p class="text-sm font-medium mb-1">Catat Transaksi</p>
                    <p class="text-xs text-gray-400">Pilih kategori yang sama dengan budget</p>
                </div>
                <div class="bg-black/20 rounded-xl p-4">
                    <div class="w-8 h-8 bg-blue-500/20 rounded-lg flex items-center justify-center mb-2">
                        <span class="text-blue-400 text-sm">3</span>
                    </div>
                    <p class="text-sm font-medium mb-1">Pantau Progress</p>
                    <p class="text-xs text-gray-400">Lihat sisa anggaran secara real-time</p>
                </div>
            </div>
            
            <div class="text-center">
                <a href="{{ route('budget.create') }}"
                   class="inline-flex items-center gap-2 bg-emerald-500/20 border border-emerald-500/30 text-emerald-400 px-4 py-3 rounded-xl text-sm hover:bg-emerald-500/30 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Buat Budget Pertama
                </a>
            </div>
        </div>
    @endif
</div>

            <!-- Comparison Cards - Minimalis -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4 mb-6">
                
                <!-- Weekly Comparison - HANYA TAMPIL JIKA RELEVAN -->
                @if($showWeeklyComparison)
                <div class="bg-white dark:bg-slate-800 rounded-xl p-5 border border-slate-100 dark:border-slate-700 shadow-sm">
                    <h3 class="font-semibold mb-3 text-slate-900 dark:text-white">Perbandingan Mingguan</h3>
                    <div class="space-y-3">
                        <div>
                            <div class="flex justify-between items-center mb-1">
                                <span class="text-sm text-slate-600 dark:text-slate-400">Pendapatan</span>
                                <span class="text-xs font-medium px-2 py-1 rounded-full bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300">
                                    Minggu Ini
                                </span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="font-medium">Rp {{ number_format($weekCurrentIncome,0,',','.') }}</span>
                                <span class="text-sm {{ $weekCurrentIncome - $weekPrevIncome >= 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                                    @php
                                        // PERBAIKAN: Handle division by zero dengan aman
                                        if($weekPrevIncome != 0) {
                                            $percentage = (($weekCurrentIncome - $weekPrevIncome) / $weekPrevIncome) * 100;
                                            echo number_format($percentage, 1) . '%';
                                        } elseif($weekCurrentIncome > 0) {
                                            echo '+∞%';
                                        } else {
                                            echo '0%';
                                        }
                                    @endphp
                                    <svg class="inline w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                            d="{{ $weekCurrentIncome - $weekPrevIncome >= 0 ? 'M5 15l7-7 7 7' : 'M19 9l-7 7-7-7' }}" />
                                    </svg>
                                </span>
                            </div>
                        </div>
                        
                        <div class="border-t border-slate-100 dark:border-slate-700 pt-3">
                            <div class="flex justify-between items-center mb-1">
                                <span class="text-sm text-slate-600 dark:text-slate-400">Pengeluaran</span>
                                <span class="text-xs font-medium px-2 py-1 rounded-full bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300">
                                    Minggu Ini
                                </span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="font-medium">Rp {{ number_format($weekCurrentExpense,0,',','.') }}</span>
                                <span class="text-sm {{ $weekCurrentExpense - $weekPrevExpense <= 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                                    @php
                                        // PERBAIKAN: Handle division by zero dengan aman
                                        if($weekPrevExpense != 0) {
                                            $percentage = (($weekCurrentExpense - $weekPrevExpense) / $weekPrevExpense) * 100;
                                            echo number_format($percentage, 1) . '%';
                                        } elseif($weekCurrentExpense > 0) {
                                            echo '+∞%';
                                        } else {
                                            echo '0%';
                                        }
                                    @endphp
                                    <svg class="inline w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                            d="{{ $weekCurrentExpense - $weekPrevExpense <= 0 ? 'M5 15l7-7 7 7' : 'M19 9l-7 7-7-7' }}" />
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Monthly Comparison - HANYA TAMPIL JIKA RELEVAN -->
                @if($showMonthlyComparison)
                <div class="bg-white dark:bg-slate-800 rounded-xl p-5 border border-slate-100 dark:border-slate-700 shadow-sm">
                    <h3 class="font-semibold mb-3 text-slate-900 dark:text-white">Perbandingan Bulanan</h3>
                    <div class="space-y-3">
                        <div>
                            <div class="flex justify-between items-center mb-1">
                                <span class="text-sm text-slate-600 dark:text-slate-400">Pendapatan</span>
                                <span class="text-xs font-medium px-2 py-1 rounded-full bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300">
                                    Bulan Ini
                                </span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="font-medium">Rp {{ number_format($monthCurrentIncome,0,',','.') }}</span>
                                <span class="text-sm {{ $monthCurrentIncome - $monthPrevIncome >= 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                                    @php
                                        // PERBAIKAN: Handle division by zero dengan aman
                                        if($monthPrevIncome != 0) {
                                            $percentage = (($monthCurrentIncome - $monthPrevIncome) / $monthPrevIncome) * 100;
                                            echo number_format($percentage, 1) . '%';
                                        } elseif($monthCurrentIncome > 0) {
                                            echo '+∞%';
                                        } else {
                                            echo '0%';
                                        }
                                    @endphp
                                    <svg class="inline w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                            d="{{ $monthCurrentIncome - $monthPrevIncome >= 0 ? 'M5 15l7-7 7 7' : 'M19 9l-7 7-7-7' }}" />
                                    </svg>
                                </span>
                            </div>
                        </div>
                        
                        <div class="border-t border-slate-100 dark:border-slate-700 pt-3">
                            <div class="flex justify-between items-center mb-1">
                                <span class="text-sm text-slate-600 dark:text-slate-400">Pengeluaran</span>
                                <span class="text-xs font-medium px-2 py-1 rounded-full bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300">
                                    Bulan Ini
                                </span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="font-medium">Rp {{ number_format($monthCurrentExpense,0,',','.') }}</span>
                                <span class="text-sm {{ $monthCurrentExpense - $monthPrevExpense <= 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                                    @php
                                        // PERBAIKAN: Handle division by zero dengan aman
                                        if($monthPrevExpense != 0) {
                                            $percentage = (($monthCurrentExpense - $monthPrevExpense) / $monthPrevExpense) * 100;
                                            echo number_format($percentage, 1) . '%';
                                        } elseif($monthCurrentExpense > 0) {
                                            echo '+∞%';
                                        } else {
                                            echo '0%';
                                        }
                                    @endphp
                                    <svg class="inline w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                            d="{{ $monthCurrentExpense - $monthPrevExpense <= 0 ? 'M5 15l7-7 7 7' : 'M19 9l-7 7-7-7' }}" />
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Info jika tidak ada perbandingan yang ditampilkan -->
                @if(!$showWeeklyComparison && !$showMonthlyComparison)
                <div class="col-span-2 bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-4 hover:bg-white/10 transition-all">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-blue-500/20 rounded-xl flex items-center justify-center">
                            <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium">Info Perbandingan</p>
                            <p class="text-xs text-gray-400">
                                @if($periode == 'tahun')
                                    Perbandingan mingguan dan bulanan tidak ditampilkan untuk periode tahunan.
                                @else
                                    Pilih periode harian, mingguan, atau bulanan untuk melihat perbandingan.
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
                @endif

            </div>

            <!-- Filters - Compact -->
            <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-4 mb-6">
                <form method="GET" class="flex flex-col sm:flex-row gap-3">
                    
                    <select name="periode" 
                            class="flex-1 bg-slate-900 border border-white/10 rounded-xl px-3 py-2 text-sm text-white focus:outline-none focus:border-emerald-500/50 transition-colors [&>option]:bg-slate-900 [&>option]:text-white" 
                            onchange="this.form.submit()">
                        <option value="hari" {{ $periode=='hari'?'selected':'' }}>Harian (7 hari terakhir)</option>
                        <option value="minggu" {{ $periode=='minggu'?'selected':'' }}>Mingguan (8 minggu terakhir)</option>
                        <option value="bulan" {{ $periode=='bulan'?'selected':'' }}>Bulanan (12 bulan terakhir)</option>
                        <option value="tahun" {{ $periode=='tahun'?'selected':'' }}>Tahunan (5 tahun terakhir)</option>
                    </select>

                    <select name="kategori" 
                            class="flex-1 bg-slate-900 border border-white/10 rounded-xl px-3 py-2 text-sm text-white focus:outline-none focus:border-emerald-500/50 transition-colors [&>option]:bg-slate-900 [&>option]:text-white" 
                            onchange="this.form.submit()">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ $selectedCategory==$cat?'selected':'' }}>{{ $cat }}</option>
                        @endforeach
                    </select>

                    <a href="{{ route('dashboard.export.pdf', ['periode'=>$periode,'kategori'=>$selectedCategory]) }}" 
                       class="bg-blue-500/20 border border-blue-500/30 text-blue-400 px-4 py-2 rounded-xl text-sm font-medium hover:bg-blue-500/30 transition-all flex items-center justify-center gap-2 whitespace-nowrap">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span class="hidden sm:inline">Export PDF</span>
                    </a>

                </form>
            </div>

            <!-- Charts - Side by Side on Desktop, Stacked on Mobile -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
                
                <!-- Bar Chart -->
                <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-4">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-sm font-semibold">Grafik Bar</h3>
                        <span class="text-xs text-gray-400 bg-black/30 px-2 py-1 rounded">
                            {{ $periode == 'hari' ? '7 Hari Terakhir' : 
                               ($periode == 'minggu' ? '8 Minggu Terakhir' : 
                               ($periode == 'bulan' ? '12 Bulan Terakhir' : '5 Tahun Terakhir')) }}
                        </span>
                    </div>
                    <div class="bg-black/20 rounded-xl p-3 h-[250px] relative">
                        <div id="barChartLoading" class="absolute inset-0 flex items-center justify-center bg-black/30 rounded-xl z-10 ">
                            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-emerald-400"></div>
                        </div>
                        <canvas id="barChart"></canvas>
                    </div>
                </div>

                <!-- Line Chart -->
                <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-4">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-sm font-semibold">Grafik Line</h3>
                        <span class="text-xs text-gray-400 bg-black/30 px-2 py-1 rounded">
                            {{ $periode == 'hari' ? '7 Hari Terakhir' : 
                               ($periode == 'minggu' ? '8 Minggu Terakhir' : 
                               ($periode == 'bulan' ? '12 Bulan Terakhir' : '5 Tahun Terakhir')) }}
                        </span>
                    </div>
                    <div class="bg-black/20 rounded-xl p-3 h-[250px] relative">
                        <div id="lineChartLoading" class="absolute inset-0 flex items-center justify-center bg-black/30 rounded-xl z-10">
                            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-emerald-400"></div>
                        </div>
                        <canvas id="lineChart"></canvas>
                    </div>
                </div>

            </div>

            <!-- Recent Transactions - Mobile Optimized -->
            <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-4">
                <div class="flex justify-between items-center mb-4">
                    <div>
                        <h3 class="text-sm font-semibold">Transaksi Terbaru</h3>
                        <p class="text-xs text-gray-400 mt-1">
                            @if($selectedCategory)
                                Filter: Kategori "{{ $selectedCategory }}"
                            @else
                                Semua kategori
                            @endif
                        </p>
                    </div>
                    <a href="{{ route('transactions.index') }}" class="text-blue-400 text-xs hover:underline flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        </svg>
                        Lihat Semua
                    </a>
                </div>

                @if($recentTransactions->count() > 0)
                <!-- Mobile View -->
                <div class="block lg:hidden space-y-3">
                    @foreach($recentTransactions as $t)
                        <div class="bg-white/5 rounded-xl p-3 border border-white/10 hover:bg-white/10 transition-colors">
                            <div class="flex justify-between items-start mb-2">
                                <div class="flex items-center gap-2">
                                    @if($t->jenis === 'income')
                                        <div class="w-6 h-6 bg-emerald-500/20 rounded-lg flex items-center justify-center">
                                            <svg class="w-3 h-3 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12"/>
                                            </svg>
                                        </div>
                                    @else
                                        <div class="w-6 h-6 bg-red-500/20 rounded-lg flex items-center justify-center">
                                            <svg class="w-3 h-3 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6"/>
                                            </svg>
                                        </div>
                                    @endif
                                    <div>
                                        <p class="text-sm font-medium">{{ $t->kategori }}</p>
                                        <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($t->tanggal)->format('d M Y') }}</p>
                                    </div>
                                </div>
                                <p class="text-sm font-bold {{ $t->jenis === 'income' ? 'text-emerald-400' : 'text-red-400' }}">
                                    Rp {{ number_format($t->nominal,0,',','.') }}
                                </p>
                            </div>
                            @if($t->deskripsi)
                                <p class="text-xs text-gray-500 truncate">{{ $t->deskripsi }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>

                <!-- Desktop View -->
                <div class="hidden lg:block overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead>
                            <tr class="text-gray-400 text-xs uppercase border-b border-white/10">
                                <th class="p-2">Tanggal</th>
                                <th class="p-2">Jenis</th>
                                <th class="p-2">Kategori</th>
                                <th class="p-2">Nominal</th>
                                <th class="p-2">Deskripsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentTransactions as $t)
                                <tr class="border-b border-white/5 hover:bg-white/5 transition-colors">
                                    <td class="p-2 text-xs">{{ \Carbon\Carbon::parse($t->tanggal)->format('d M Y') }}</td>
                                    <td class="p-2">
                                        @if($t->jenis === 'income')
                                            <span class="inline-flex items-center gap-1 text-emerald-400 text-xs font-semibold">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12"/>
                                                </svg>
                                                Masuk
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 text-red-400 text-xs font-semibold">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6"/>
                                                </svg>
                                                Keluar
                                            </span>
                                        @endif
                                    </td>
                                    <td class="p-2 text-xs">
                                        <span class="bg-white/5 px-2 py-1 rounded text-xs">{{ $t->kategori }}</span>
                                    </td>
                                    <td class="p-2 text-xs font-semibold {{ $t->jenis === 'income' ? 'text-emerald-400' : 'text-red-400' }}">
                                        Rp {{ number_format($t->nominal,0,',','.') }}
                                    </td>
                                    <td class="p-2 text-xs text-gray-400 max-w-xs truncate">{{ $t->deskripsi ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-8">
                    <div class="w-16 h-16 mx-auto bg-white/5 rounded-full flex items-center justify-center mb-3">
                        <svg class="w-8 h-8 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <p class="text-gray-500 text-sm">
                        @if($selectedCategory)
                            Tidak ada transaksi untuk kategori "{{ $selectedCategory }}" dalam periode ini.
                        @else
                            Belum ada transaksi dalam periode ini.
                        @endif
                    </p>
                    <a href="{{ route('transactions.create') }}" class="inline-block mt-3 text-blue-400 text-xs hover:underline">
                        + Tambah Transaksi Baru
                    </a>
                </div>
                @endif
            </div>

        </div>

        <!-- Floating Action Button -->
        <div class="fixed bottom-6 right-6 z-50">
            <div class="relative">
                <!-- Main FAB -->
                <button id="fabMain" 
                        class="bg-emerald-500 text-white p-4 rounded-full shadow-lg hover:bg-emerald-600 transition-all duration-300 flex items-center justify-center">
                    <svg id="fabIcon" class="w-6 h-6 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                </button>
                
                <!-- Sub Buttons -->
                <div id="fabMenu" class="absolute bottom-full right-0 mb-3 space-y-2 hidden">
                    <!-- Budget -->
                    <a href="{{ route('budget.index') }}"
                       class="bg-emerald-500 text-white p-3 rounded-full shadow-lg hover:bg-emerald-600 transition-all duration-300 flex items-center justify-center transform scale-0 opacity-0"
                       id="fabBudget">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        <span class="absolute right-full mr-2 bg-slate-800 text-white text-xs px-2 py-1 rounded whitespace-nowrap opacity-0">
                            Budget
                        </span>
                    </a>
                    
                    <!-- New Transaction -->
                    <a href="{{ route('transactions.create') }}"
                       class="bg-blue-500 text-white p-3 rounded-full shadow-lg hover:bg-blue-600 transition-all duration-300 flex items-center justify-center transform scale-0 opacity-0"
                       id="fabTransaction">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        <span class="absolute right-full mr-2 bg-slate-800 text-white text-xs px-2 py-1 rounded whitespace-nowrap opacity-0">
                            Transaksi Baru
                        </span>
                    </a>
                    
                    <!-- New Budget -->
                    <a href="{{ route('budget.create') }}"
                       class="bg-purple-500 text-white p-3 rounded-full shadow-lg hover:bg-purple-600 transition-all duration-300 flex items-center justify-center transform scale-0 opacity-0"
                       id="fabNewBudget">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        <span class="absolute right-full mr-2 bg-slate-800 text-white text-xs px-2 py-1 rounded whitespace-nowrap opacity-0">
                            Budget Baru
                        </span>
                    </a>
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const chartColors = {
                income: {
                    bg: 'rgba(52, 211, 153, 0.8)',
                    border: 'rgba(52, 211, 153, 1)',
                },
                expense: {
                    bg: 'rgba(248, 113, 113, 0.8)',
                    border: 'rgba(248, 113, 113, 1)',
                }
            };

            const chartOptions = {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { 
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.9)',
                        padding: 8,
                        titleFont: { size: 11 },
                        bodyFont: { size: 10 },
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': Rp ' + context.parsed.y.toLocaleString('id-ID');
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { color: 'rgba(255, 255, 255, 0.05)' },
                        ticks: { 
                            color: '#9CA3AF', 
                            font: { size: 10 },
                            maxRotation: 45,
                            minRotation: 45
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: 'rgba(255, 255, 255, 0.05)' },
                        ticks: { 
                            color: '#9CA3AF', 
                            font: { size: 10 },
                            callback: function(value) {
                                if (value >= 1000000000) {
                                    return (value/1000000000).toFixed(1) + 'B';
                                } else if (value >= 1000000) {
                                    return (value/1000000).toFixed(1) + 'M';
                                } else if (value >= 1000) {
                                    return (value/1000).toFixed(1) + 'K';
                                }
                                return value;
                            }
                        }
                    }
                }
            };

            // Show loading
            const barLoading = document.getElementById('barChartLoading');
            const lineLoading = document.getElementById('lineChartLoading');
            
            if (barLoading) barLoading.style.display = 'flex';
            if (lineLoading) lineLoading.style.display = 'flex';

            // Bar Chart
            const barCtx = document.getElementById('barChart');
            if (barCtx) {
                setTimeout(() => {
                    new Chart(barCtx, {
                        type: 'bar',
                        data: {
                            labels: @json($chartData['labels'] ?? []),
                            datasets: [
                                {
                                    label: 'Income',
                                    data: @json($chartData['income'] ?? []),
                                    backgroundColor: chartColors.income.bg,
                                    borderColor: chartColors.income.border,
                                    borderWidth: 1,
                                    borderRadius: 6,
                                },
                                {
                                    label: 'Expense',
                                    data: @json($chartData['expense'] ?? []),
                                    backgroundColor: chartColors.expense.bg,
                                    borderColor: chartColors.expense.border,
                                    borderWidth: 1,
                                    borderRadius: 6,
                                },
                            ]
                        },
                        options: chartOptions
                    });
                    if (barLoading) barLoading.style.display = 'none';
                }, 300);
            }

            // Line Chart
            const lineCtx = document.getElementById('lineChart');
            if (lineCtx) {
                setTimeout(() => {
                    new Chart(lineCtx, {
                        type: 'line',
                        data: {
                            labels: @json($chartData['labels'] ?? []),
                            datasets: [
                                {
                                    label: 'Income',
                                    data: @json($chartData['income'] ?? []),
                                    borderColor: chartColors.income.border,
                                    backgroundColor: 'rgba(52, 211, 153, 0.1)',
                                    tension: 0.4,
                                    fill: true,
                                    pointRadius: 3,
                                    pointBackgroundColor: chartColors.income.border,
                                },
                                {
                                    label: 'Expense',
                                    data: @json($chartData['expense'] ?? []),
                                    borderColor: chartColors.expense.border,
                                    backgroundColor: 'rgba(248, 113, 113, 0.1)',
                                    tension: 0.4,
                                    fill: true,
                                    pointRadius: 3,
                                    pointBackgroundColor: chartColors.expense.border,
                                }
                            ]
                        },
                        options: chartOptions
                    });
                    if (lineLoading) lineLoading.style.display = 'none';
                }, 500);
            }

            // FAB Animation
            const fabMain = document.getElementById('fabMain');
            const fabMenu = document.getElementById('fabMenu');
            const fabIcon = document.getElementById('fabIcon');
            let isOpen = false;

            fabMain.addEventListener('click', function(e) {
                e.stopPropagation();
                isOpen = !isOpen;
                
                if (isOpen) {
                    // Open menu
                    fabMenu.classList.remove('hidden');
                    fabIcon.style.transform = 'rotate(45deg)';
                    
                    // Animate sub buttons
                    const buttons = fabMenu.children;
                    setTimeout(() => {
                        Array.from(buttons).forEach((btn, index) => {
                            setTimeout(() => {
                                btn.classList.remove('scale-0', 'opacity-0');
                                btn.classList.add('scale-100', 'opacity-100');
                                
                                // Show tooltip on hover
                                btn.addEventListener('mouseenter', function() {
                                    this.children[1].classList.remove('opacity-0');
                                });
                                btn.addEventListener('mouseleave', function() {
                                    this.children[1].classList.add('opacity-0');
                                });
                            }, index * 100);
                        });
                    }, 50);
                } else {
                    // Close menu
                    fabIcon.style.transform = 'rotate(0deg)';
                    
                    // Animate sub buttons out
                    const buttons = fabMenu.children;
                    Array.from(buttons).forEach((btn, index) => {
                        btn.classList.remove('scale-100', 'opacity-100');
                        btn.classList.add('scale-0', 'opacity-0');
                    });
                    
                    setTimeout(() => {
                        fabMenu.classList.add('hidden');
                    }, 300);
                }
            });

            // Close menu when clicking outside
            document.addEventListener('click', function() {
                if (isOpen) {
                    isOpen = false;
                    fabIcon.style.transform = 'rotate(0deg)';
                    
                    const buttons = fabMenu.children;
                    Array.from(buttons).forEach(btn => {
                        btn.classList.remove('scale-100', 'opacity-100');
                        btn.classList.add('scale-0', 'opacity-0');
                    });
                    
                    setTimeout(() => {
                        fabMenu.classList.add('hidden');
                    }, 300);
                }
            });

            // Dark theme for selects
            document.querySelectorAll('select').forEach(select => {
                select.style.colorScheme = 'dark';
            });
        });
    </script>
</x-app-layout>