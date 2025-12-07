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
                    <h1 class="text-2xl sm:text-3xl font-bold mb-1">Budget Management</h1>
                    <p class="text-gray-500 text-xs sm:text-sm">Kelola anggaran bulanan Anda</p>
                </div>
                <div class="flex items-center gap-3">
                    <div class="bg-white/10 backdrop-blur-sm border border-white/20 px-4 py-2 rounded-xl">
                        <p class="text-xs text-gray-400">Bulan</p>
                        <p class="font-semibold">{{ \Carbon\Carbon::now()->translatedFormat('F Y') }}</p>
                    </div>
                    <a href="{{ route('dashboard') }}" 
                       class="bg-white/10 hover:bg-white/20 border border-white/20 text-white p-2 sm:px-4 sm:py-2 rounded-xl transition-all duration-300 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        <span class="hidden sm:inline text-sm font-medium">Dashboard</span>
                    </a>
                </div>
            </div>

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <!-- Total Budget -->
                <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-4 hover:bg-white/10 transition-all">
                    <div class="flex items-center gap-2 mb-2">
                        <div class="w-8 h-8 bg-blue-500/20 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                        </div>
                        <span class="text-xs text-gray-400">Total Budget</span>
                    </div>
                    <p class="text-lg sm:text-xl font-bold text-blue-400">
                        @if($totalBudget >= 1000000)
                            {{ number_format($totalBudget/1000000, 1) }}M
                        @elseif($totalBudget >= 1000)
                            {{ number_format($totalBudget/1000, 1) }}K
                        @else
                            {{ number_format($totalBudget, 0) }}
                        @endif
                    </p>
                    <p class="text-xs text-gray-500 mt-1">Rp {{ number_format($totalBudget,0,',','.') }}</p>
                </div>

                <!-- Total Terpakai -->
                <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-4 hover:bg-white/10 transition-all">
                    <div class="flex items-center gap-2 mb-2">
                        <div class="w-8 h-8 bg-red-500/20 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6"/>
                            </svg>
                        </div>
                        <span class="text-xs text-gray-400">Total Terpakai</span>
                    </div>
                    <p class="text-lg sm:text-xl font-bold text-red-400">
                        @if($totalTerpakai >= 1000000)
                            {{ number_format($totalTerpakai/1000000, 1) }}M
                        @elseif($totalTerpakai >= 1000)
                            {{ number_format($totalTerpakai/1000, 1) }}K
                        @else
                            {{ number_format($totalTerpakai, 0) }}
                        @endif
                    </p>
                    <p class="text-xs text-gray-500 mt-1">Rp {{ number_format($totalTerpakai,0,',','.') }}</p>
                </div>

                <!-- Sisa Budget -->
                <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-4 hover:bg-white/10 transition-all">
                    <div class="flex items-center gap-2 mb-2">
                        <div class="w-8 h-8 bg-emerald-500/20 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <span class="text-xs text-gray-400">Sisa Budget</span>
                    </div>
                    <p class="text-lg sm:text-xl font-bold {{ $totalSisa >= 0 ? 'text-emerald-400' : 'text-red-400' }}">
                        @if(abs($totalSisa) >= 1000000)
                            {{ number_format($totalSisa/1000000, 1) }}M
                        @elseif(abs($totalSisa) >= 1000)
                            {{ number_format($totalSisa/1000, 1) }}K
                        @else
                            {{ number_format($totalSisa, 0) }}
                        @endif
                    </p>
                    <p class="text-xs text-gray-500 mt-1">Rp {{ number_format($totalSisa,0,',','.') }}</p>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-4 mb-6">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="text-center">
                        <p class="text-2xl font-bold">{{ $budgets->count() }}</p>
                        <p class="text-xs text-gray-400">Total Kategori</p>
                    </div>
                    <div class="text-center">
                        @php
                            $overBudget = $budgets->filter(function($b) {
                                return $b->persentase >= 100;
                            })->count();
                        @endphp
                        <p class="text-2xl font-bold {{ $overBudget > 0 ? 'text-red-400' : 'text-emerald-400' }}">
                            {{ $overBudget }}
                        </p>
                        <p class="text-xs text-gray-400">Over Budget</p>
                    </div>
                    <div class="text-center">
                        @php
                            $warningBudget = $budgets->filter(function($b) {
                                return $b->persentase >= 80 && $b->persentase < 100;
                            })->count();
                        @endphp
                        <p class="text-2xl font-bold {{ $warningBudget > 0 ? 'text-yellow-400' : 'text-gray-400' }}">
                            {{ $warningBudget }}
                        </p>
                        <p class="text-xs text-gray-400">Warning</p>
                    </div>
                    <div class="text-center">
                        @php
                            $safeBudget = $budgets->filter(function($b) {
                                return $b->persentase < 80;
                            })->count();
                        @endphp
                        <p class="text-2xl font-bold text-emerald-400">{{ $safeBudget }}</p>
                        <p class="text-xs text-gray-400">Aman</p>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-3 mb-6">
                <a href="{{ route('budget.create') }}"
                   class="bg-emerald-500/20 border border-emerald-500/30 text-emerald-400 px-4 py-3 rounded-xl text-sm font-medium hover:bg-emerald-500/30 transition-all flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Budget Baru
                </a>
                
                @if($kategoriTanpaBudget->count() > 0)
                <div class="relative group">
                    <button id="quickAddBtn"
                            class="bg-blue-500/20 border border-blue-500/30 text-blue-400 px-4 py-3 rounded-xl text-sm font-medium hover:bg-blue-500/30 transition-all flex items-center justify-center gap-2 w-full">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                        Quick Add ({{ $kategoriTanpaBudget->count() }})
                    </button>
                    
                    <!-- Quick Add Dropdown -->
                    <div id="quickAddDropdown" class="absolute hidden group-hover:block w-full mt-1 z-10">
                        <div class="bg-slate-800 border border-slate-700 rounded-xl shadow-lg p-3">
                            <p class="text-xs text-gray-400 mb-2">Kategori tanpa budget:</p>
                            @foreach($kategoriTanpaBudget as $kategori)
                                <a href="{{ route('budget.create') }}?kategori={{ urlencode($kategori) }}"
                                   class="block text-sm p-2 hover:bg-slate-700 rounded-lg mb-1 last:mb-0">
                                   {{ $kategori }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <!-- Budget List -->
            <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-4 mb-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-sm font-semibold">Daftar Budget</h3>
                    <span class="text-xs text-gray-400 bg-black/30 px-2 py-1 rounded">
                        {{ $budgets->count() }} Kategori
                    </span>
                </div>

                @if($budgets->count() > 0)
                    <div class="space-y-4">
                        @foreach($budgets as $budget)
                            <div class="bg-white/5 rounded-xl p-4 border border-white/10 hover:bg-white/10 transition-all">
                                <div class="flex justify-between items-start mb-3">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 {{ $budget->warna ?? 'bg-blue-500/20' }} rounded-xl flex items-center justify-center">
                                            <svg class="w-5 h-5 {{ $budget->warna ? str_replace('bg-', 'text-', $budget->warna) : 'text-blue-400' }}" 
                                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold">{{ $budget->kategori }}</h4>
                                            @if($budget->deskripsi)
                                                <p class="text-xs text-gray-400">{{ Str::limit($budget->deskripsi, 50) }}</p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('budget.show', $budget) }}"
                                           class="text-blue-400 hover:text-blue-300 p-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                        </a>
                                        <a href="{{ route('budget.edit', $budget) }}"
                                           class="text-yellow-400 hover:text-yellow-300 p-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </a>
                                    </div>
                                </div>

                                <!-- Progress Bar -->
                                <div class="mb-3">
                                    <div class="flex justify-between items-center mb-1">
                                        <span class="text-xs text-gray-400">Progress</span>
                                        <span class="text-xs font-semibold {{ $budget->persentase >= 100 ? 'text-red-400' : ($budget->persentase >= 80 ? 'text-yellow-400' : 'text-emerald-400') }}">
                                            {{ number_format($budget->persentase, 1) }}%
                                        </span>
                                    </div>
                                    <div class="w-full bg-gray-800 rounded-full h-2">
                                        <div class="h-2 rounded-full {{ $budget->persentase >= 100 ? 'bg-red-500' : ($budget->persentase >= 80 ? 'bg-yellow-500' : 'bg-emerald-500') }}"
                                             style="width: {{ min($budget->persentase, 100) }}%">
                                        </div>
                                    </div>
                                </div>

                                <!-- Amount Details -->
                                <div class="grid grid-cols-3 gap-3">
                                    <div class="text-center">
                                        <p class="text-xs text-gray-400">Budget</p>
                                        <p class="font-semibold">Rp {{ number_format($budget->jumlah,0,',','.') }}</p>
                                    </div>
                                    <div class="text-center">
                                        <p class="text-xs text-gray-400">Terpakai</p>
                                        <p class="font-semibold {{ $budget->terpakai > $budget->jumlah ? 'text-red-400' : 'text-white' }}">
                                            Rp {{ number_format($budget->terpakai,0,',','.') }}
                                        </p>
                                    </div>
                                    <div class="text-center">
                                        <p class="text-xs text-gray-400">Sisa</p>
                                        <p class="font-semibold {{ $budget->sisa >= 0 ? 'text-emerald-400' : 'text-red-400' }}">
                                            Rp {{ number_format($budget->sisa,0,',','.') }}
                                        </p>
                                    </div>
                                </div>

                                <!-- Action Buttons -->
                                <div class="flex gap-2 mt-3">
                                    <a href="{{ route('budget.show', $budget) }}"
                                       class="flex-1 text-center bg-white/10 hover:bg-white/20 text-white text-xs py-2 rounded-lg transition">
                                        Detail
                                    </a>
                                    <form action="{{ route('budget.destroy', $budget) }}" 
                                          method="POST" class="flex-1">
                                        @csrf @method('DELETE')
                                        <button type="submit" 
                                                onclick="return confirm('Hapus budget {{ $budget->kategori }}?')"
                                                class="w-full text-center bg-red-500/20 hover:bg-red-500/30 text-red-400 text-xs py-2 rounded-lg transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <div class="w-16 h-16 mx-auto bg-white/5 rounded-full flex items-center justify-center mb-3">
                            <svg class="w-8 h-8 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                        </div>
                        <p class="text-gray-400 text-sm mb-2">Belum ada budget untuk bulan ini.</p>
                        <p class="text-gray-500 text-xs mb-4">Buat budget untuk mengontrol pengeluaran Anda.</p>
                        <a href="{{ route('budget.create') }}"
                           class="inline-flex items-center gap-2 bg-emerald-500/20 border border-emerald-500/30 text-emerald-400 px-4 py-2 rounded-xl text-sm hover:bg-emerald-500/30 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Buat Budget Pertama
                        </a>
                    </div>
                @endif
            </div>

            <!-- Tips Section -->
            <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-4">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-8 h-8 bg-purple-500/20 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold">Tips Mengelola Budget</h3>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <div class="bg-black/20 rounded-lg p-3">
                        <p class="text-xs text-gray-400 mb-1">📊 50/30/20 Rule</p>
                        <p class="text-sm">50% kebutuhan, 30% keinginan, 20% tabungan</p>
                    </div>
                    <div class="bg-black/20 rounded-lg p-3">
                        <p class="text-xs text-gray-400 mb-1">🔔 Pantau Rutin</p>
                        <p class="text-sm">Cek budget setiap minggu untuk kontrol yang lebih baik</p>
                    </div>
                    <div class="bg-black/20 rounded-lg p-3">
                        <p class="text-xs text-gray-400 mb-1">🎯 Realistis</p>
                        <p class="text-sm">Buat budget sesuai penghasilan dan gaya hidup</p>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        // Quick Add Dropdown Toggle
        document.getElementById('quickAddBtn')?.addEventListener('click', function() {
            const dropdown = document.getElementById('quickAddDropdown');
            dropdown.classList.toggle('hidden');
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('quickAddDropdown');
            const button = document.getElementById('quickAddBtn');
            
            if (dropdown && button) {
                if (!dropdown.contains(event.target) && !button.contains(event.target)) {
                    dropdown.classList.add('hidden');
                }
            }
        });
    </script>
</x-app-layout>