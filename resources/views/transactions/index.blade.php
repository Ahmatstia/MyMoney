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
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 sm:mb-8">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold mb-1">Daftar Transaksi</h1>
                    <p class="text-gray-500 text-xs sm:text-sm">Kelola semua transaksi keuangan Anda</p>
                </div>
                
                <div class="flex items-center gap-3">
                    <!-- Dashboard Button -->
                    <a href="{{ route('dashboard') }}" 
                       class="bg-white/10 hover:bg-white/20 border border-white/20 text-white p-2 sm:px-4 sm:py-2 rounded-xl transition-all duration-300 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        <span class="hidden sm:inline text-sm font-medium">Dashboard</span>
                    </a>
                    
                    <!-- Add New Button -->
                    <a href="{{ route('transactions.create') }}" 
                       class="bg-emerald-500/20 hover:bg-emerald-500/30 border border-emerald-500/30 text-emerald-400 p-2 sm:px-4 sm:py-2 rounded-xl transition-all duration-300 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        <span class="hidden sm:inline text-sm font-medium">Transaksi Baru</span>
                    </a>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-6">
                @php
                    $totalIncome = $transactions->where('jenis', 'income')->sum('nominal');
                    $totalExpense = $transactions->where('jenis', 'expense')->sum('nominal');
                    $balance = $totalIncome - $totalExpense;
                @endphp
                
                <!-- Total Transaksi -->
                <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-4 hover:bg-white/10 transition-all">
                    <div class="flex items-center gap-2 mb-2">
                        <div class="w-8 h-8 bg-purple-500/20 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                        </div>
                        <span class="text-xs text-gray-400">Total</span>
                    </div>
                    <p class="text-lg sm:text-xl font-bold text-purple-400">{{ $transactions->count() }}</p>
                    <p class="text-xs text-gray-500 mt-1">Transaksi</p>
                </div>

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
                        Rp {{ number_format($totalIncome,0,',','.') }}
                    </p>
                    <p class="text-xs text-gray-500 mt-1">{{ $transactions->where('jenis', 'income')->count() }} transaksi</p>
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
                        Rp {{ number_format($totalExpense,0,',','.') }}
                    </p>
                    <p class="text-xs text-gray-500 mt-1">{{ $transactions->where('jenis', 'expense')->count() }} transaksi</p>
                </div>

                <!-- Balance -->
                <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-4 hover:bg-white/10 transition-all">
                    <div class="flex items-center gap-2 mb-2">
                        <div class="w-8 h-8 bg-blue-500/20 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <span class="text-xs text-gray-400">Balance</span>
                    </div>
                    <p class="text-lg sm:text-xl font-bold {{ $balance >= 0 ? 'text-blue-400' : 'text-red-400' }}">
                        Rp {{ number_format($balance,0,',','.') }}
                    </p>
                    <p class="text-xs text-gray-500 mt-1">Netto</p>
                </div>
            </div>

            <!-- Actions Bar -->
            <div class="flex flex-col sm:flex-row gap-3 mb-6">
                <!-- Delete All Button -->
                <form action="{{ route('transactions.destroyAll') }}" method="POST" 
                      onsubmit="return confirm('Yakin hapus SEMUA transaksi? Tindakan ini tidak dapat dibatalkan!')"
                      class="sm:ml-auto">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="bg-red-500/10 hover:bg-red-500/20 border border-red-500/20 text-red-400 px-4 py-2 rounded-xl text-sm font-medium transition-all duration-300 flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Hapus Semua Transaksi
                    </button>
                </form>
            </div>

            <!-- Transactions Table -->
            <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl overflow-hidden">
                <div class="p-4 sm:p-6 border-b border-white/10">
                    <h3 class="text-sm font-semibold">Semua Transaksi</h3>
                </div>

                @if($transactions->count() > 0)
                    <!-- Mobile View -->
                    <div class="block lg:hidden">
                        <div class="divide-y divide-white/10">
                            @foreach($transactions as $transaction)
                                <div class="p-4 hover:bg-white/5 transition-colors">
                                    <div class="flex justify-between items-start mb-2">
                                        <div class="flex-1">
                                            <div class="flex items-center gap-2 mb-1">
                                                @if($transaction->jenis === 'income')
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
                                                <span class="text-sm font-medium">{{ $transaction->kategori }}</span>
                                            </div>
                                            <p class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($transaction->tanggal)->format('d M Y') }}</p>
                                            @if($transaction->deskripsi)
                                                <p class="text-xs text-gray-500 mt-1 truncate">{{ $transaction->deskripsi }}</p>
                                            @endif
                                        </div>
                                        <div class="text-right ml-4">
                                            <p class="text-sm font-bold {{ $transaction->jenis === 'income' ? 'text-emerald-400' : 'text-red-400' }}">
                                                {{ $transaction->jenis === 'income' ? '+' : '-' }}Rp {{ number_format($transaction->nominal,0,',','.') }}
                                            </p>
                                            <!-- Action Buttons Mobile -->
                                            <div class="flex gap-2 mt-2">
                                                <a href="{{ route('transactions.edit', $transaction) }}"
                                                   class="text-yellow-400 hover:text-yellow-300 p-1">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                    </svg>
                                                </a>
                                                <form action="{{ route('transactions.destroy', $transaction) }}" 
                                                      method="POST" 
                                                      onsubmit="return confirm('Hapus transaksi ini?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="text-red-400 hover:text-red-300 p-1">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                        </svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Desktop View -->
                    <div class="hidden lg:block overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="text-left text-xs text-gray-400 border-b border-white/10">
                                    <th class="p-4 font-medium">Tanggal</th>
                                    <th class="p-4 font-medium">Jenis</th>
                                    <th class="p-4 font-medium">Kategori</th>
                                    <th class="p-4 font-medium">Nominal</th>
                                    <th class="p-4 font-medium">Deskripsi</th>
                                    <th class="p-4 font-medium text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/10">
                                @foreach($transactions as $transaction)
                                    <tr class="hover:bg-white/5 transition-colors">
                                        <td class="p-4 text-sm">
                                            {{ \Carbon\Carbon::parse($transaction->tanggal)->format('d M Y') }}
                                        </td>
                                        <td class="p-4">
                                            @if($transaction->jenis === 'income')
                                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-emerald-500/10 text-emerald-400 text-xs font-medium">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12"/>
                                                    </svg>
                                                    Masuk
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-red-500/10 text-red-400 text-xs font-medium">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6"/>
                                                    </svg>
                                                    Keluar
                                                </span>
                                            @endif
                                        </td>
                                        <td class="p-4 text-sm">
                                            <span class="bg-white/5 px-3 py-1 rounded-lg text-xs">{{ $transaction->kategori }}</span>
                                        </td>
                                        <td class="p-4">
                                            <span class="text-sm font-semibold {{ $transaction->jenis === 'income' ? 'text-emerald-400' : 'text-red-400' }}">
                                                {{ $transaction->jenis === 'income' ? '+' : '-' }}Rp {{ number_format($transaction->nominal,0,',','.') }}
                                            </span>
                                        </td>
                                        <td class="p-4 text-sm text-gray-400 max-w-xs truncate">
                                            {{ $transaction->deskripsi ?? '-' }}
                                        </td>
                                        <td class="p-4 text-right">
                                            <div class="flex justify-end gap-2">
                                                <!-- 🔥 TOMBOL EDIT -->
                                                <a href="{{ route('transactions.edit', $transaction) }}"
                                                   class="bg-yellow-500/10 hover:bg-yellow-500/20 border border-yellow-500/20 text-yellow-400 p-2 rounded-lg transition-all duration-300 flex items-center gap-1"
                                                   title="Edit">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                    </svg>
                                                    <span class="text-xs hidden sm:inline">Edit</span>
                                                </a>
                                                
                                                <!-- Tombol Delete -->
                                                <form action="{{ route('transactions.destroy', $transaction) }}" 
                                                      method="POST"
                                                      onsubmit="return confirm('Hapus transaksi ini?')"
                                                      class="inline">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" 
                                                            class="bg-red-500/10 hover:bg-red-500/20 border border-red-500/20 text-red-400 p-2 rounded-lg transition-all duration-300 flex items-center gap-1"
                                                            title="Hapus">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                        </svg>
                                                        <span class="text-xs hidden sm:inline">Hapus</span>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination Info -->
                    <div class="p-4 border-t border-white/10 text-sm text-gray-400">
                        Menampilkan {{ $transactions->count() }} transaksi
                    </div>
                @else
                    <!-- Empty State -->
                    <div class="p-8 text-center">
                        <div class="w-16 h-16 mx-auto bg-white/5 rounded-full flex items-center justify-center mb-3">
                            <svg class="w-8 h-8 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                        </div>
                        <p class="text-gray-400 text-sm mb-2">Belum ada transaksi.</p>
                        <p class="text-gray-500 text-xs mb-4">Mulai dengan menambahkan transaksi pertama Anda.</p>
                        <a href="{{ route('transactions.create') }}"
                           class="inline-flex items-center gap-2 bg-emerald-500/20 border border-emerald-500/30 text-emerald-400 px-4 py-2 rounded-xl text-sm hover:bg-emerald-500/30 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Tambah Transaksi Pertama
                        </a>
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>