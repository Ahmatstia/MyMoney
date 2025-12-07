<x-app-layout>
    <div class="min-h-screen bg-gradient-to-b from-slate-950 via-slate-900 to-slate-950 text-white">
        
        <!-- Animated Background -->
        <div class="fixed inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-20 right-20 w-96 h-96 bg-emerald-500/10 rounded-full blur-3xl animate-pulse"></div>
            <div class="absolute bottom-20 left-20 w-96 h-96 bg-blue-500/10 rounded-full blur-3xl animate-pulse" style="animation-delay: 1s;"></div>
        </div>

        <!-- Grid Background -->
        <div class="fixed inset-0 bg-[linear-gradient(rgba(255,255,255,0.02)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.02)_1px,transparent_1px)] bg-[size:64px_64px] opacity-20 pointer-events-none"></div>

        <div class="relative z-10 max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">

            <!-- Back Button -->
            <a href="{{ route('transactions.index') }}" 
               class="inline-flex items-center space-x-2 text-gray-400 hover:text-white transition-colors mb-6 group">
                <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span class="text-sm font-medium">Kembali ke Daftar Transaksi</span>
            </a>

            <!-- Form Card -->
            <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-3xl overflow-hidden">
                
                <!-- Header -->
                <div class="p-6 sm:p-8 border-b border-white/10">
                    <h2 class="text-2xl sm:text-3xl font-bold mb-2 bg-gradient-to-r from-white to-gray-400 bg-clip-text text-transparent">
                        Tambah Transaksi
                    </h2>
                    <p class="text-gray-400 text-sm">Catat transaksi keuangan Anda</p>
                </div>

                <!-- Error Messages -->
                @if ($errors->any())
                    <div class="mx-6 sm:mx-8 mt-6 bg-red-500/10 border border-red-500/30 rounded-2xl p-4">
                        <div class="flex items-start space-x-3">
                            <svg class="w-5 h-5 text-red-400 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                            </svg>
                            <div class="flex-1">
                                <p class="text-red-400 font-semibold text-sm mb-2">Terdapat kesalahan:</p>
                                <ul class="space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li class="text-red-400 text-sm">• {{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Budget Warning -->
                @if(session('budget_warning'))
                <div class="mx-6 sm:mx-8 mt-6 bg-yellow-500/10 border border-yellow-500/20 rounded-2xl p-4">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-yellow-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                        </svg>
                        <div class="text-sm text-yellow-400">{!! session('budget_warning') !!}</div>
                    </div>
                </div>
                @endif

                <!-- Form -->
                <form method="POST" action="{{ route('transactions.store') }}" class="p-6 sm:p-8 space-y-6">
                    @csrf

                    <!-- Tanggal -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-300 mb-2">
                            Tanggal
                            <span class="text-red-400">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <input type="date" 
                                   name="tanggal" 
                                   id="tanggal"
                                   value="{{ old('tanggal', date('Y-m-d')) }}"
                                   class="w-full bg-white/5 border border-white/10 rounded-xl pl-12 pr-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-emerald-500/50 focus:ring-2 focus:ring-emerald-500/20 transition-all" 
                                   required>
                        </div>
                    </div>

                    <!-- Jenis Transaksi -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-300 mb-3">
                            Jenis Transaksi
                            <span class="text-red-400">*</span>
                        </label>
                        <div class="grid grid-cols-2 gap-3">
                            <!-- Income Option -->
                            <label class="relative cursor-pointer">
                                <input type="radio" 
                                       name="jenis" 
                                       id="jenis_income"
                                       value="income" 
                                       {{ old('jenis', 'income') == 'income' ? 'checked' : '' }}
                                       class="peer sr-only" 
                                       required
                                       onchange="toggleBudgetInfo()">
                                <div class="bg-white/5 border-2 border-white/10 rounded-2xl p-4 peer-checked:border-emerald-500 peer-checked:bg-emerald-500/10 transition-all hover:bg-white/10">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 bg-emerald-500/20 rounded-xl flex items-center justify-center">
                                            <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="font-semibold text-white">Uang Masuk</p>
                                            <p class="text-xs text-gray-400">Income</p>
                                        </div>
                                    </div>
                                </div>
                            </label>

                            <!-- Expense Option -->
                            <label class="relative cursor-pointer">
                                <input type="radio" 
                                       name="jenis" 
                                       id="jenis_expense"
                                       value="expense" 
                                       {{ old('jenis') == 'expense' ? 'checked' : '' }}
                                       class="peer sr-only"
                                       onchange="toggleBudgetInfo()">
                                <div class="bg-white/5 border-2 border-white/10 rounded-2xl p-4 peer-checked:border-red-500 peer-checked:bg-red-500/10 transition-all hover:bg-white/10">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 bg-red-500/20 rounded-xl flex items-center justify-center">
                                            <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="font-semibold text-white">Uang Keluar</p>
                                            <p class="text-xs text-gray-400">Expense</p>
                                        </div>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Kategori -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-300 mb-2">
                            Kategori
                            <span class="text-red-400">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                </svg>
                            </div>
                            <input type="text" 
                                   list="category-list" 
                                   name="kategori" 
                                   id="kategori"
                                   value="{{ old('kategori') }}"
                                   class="w-full bg-white/5 border border-white/10 rounded-xl pl-12 pr-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-emerald-500/50 focus:ring-2 focus:ring-emerald-500/20 transition-all" 
                                   placeholder="Pilih atau ketik kategori (contoh: Makan, Gaji)" 
                                   oninput="updateBudgetInfo()"
                                   required>
                            <datalist id="category-list">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat }}">
                                @endforeach
                            </datalist>
                        </div>
                        <p class="mt-2 text-xs text-gray-500">Pilih dari daftar atau ketik kategori baru</p>
                        
                        <!-- Budget Info Container -->
                        <div id="budgetInfo" class="mt-2 hidden">
                            <!-- Info akan diisi oleh JavaScript -->
                        </div>
                    </div>

                    <!-- Budget Info -->
@if(!empty($activeBudgets))
<div class="mt-4 p-4 bg-blue-500/10 border border-blue-500/20 rounded-xl">
    <div class="flex items-center gap-2 mb-2">
        <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
        </svg>
        <p class="text-sm font-medium text-blue-400">Budget Aktif</p>
    </div>
    <p class="text-xs text-gray-300 mb-2">
        Kategori berikut memiliki budget aktif bulan ini:
    </p>
    <div class="flex flex-wrap gap-2">
        @foreach($activeBudgets as $category)
            <button type="button" 
                    onclick="document.getElementById('kategori').value = '{{ $category }}'"
                    class="px-3 py-1.5 bg-white/10 hover:bg-white/20 border border-white/10 rounded-lg text-xs transition">
                {{ $category }}
            </button>
        @endforeach
    </div>
    <p class="text-xs text-blue-400 mt-2">
        💡 Pilih kategori yang sama dengan budget untuk otomatis update.
    </p>
</div>
@endif

<!-- Prefill kategori jika ada -->
@if($prefillCategory)
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('kategori').value = '{{ $prefillCategory }}';
});
</script>
@endif

                    <!-- Nominal -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-300 mb-2">
                            Nominal
                            <span class="text-red-400">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <span class="text-gray-500 font-medium">Rp</span>
                            </div>
                            <input type="number" 
                                   name="nominal" 
                                   id="nominal"
                                   value="{{ old('nominal') }}"
                                   class="w-full bg-white/5 border border-white/10 rounded-xl pl-14 pr-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-emerald-500/50 focus:ring-2 focus:ring-emerald-500/20 transition-all" 
                                   placeholder="0"
                                   min="0"
                                   required>
                        </div>
                    </div>

                    <!-- Deskripsi -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-300 mb-2">
                            Deskripsi
                            <span class="text-gray-500 text-xs font-normal">(opsional)</span>
                        </label>
                        <div class="relative">
                            <div class="absolute top-3 left-4 pointer-events-none">
                                <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/>
                                </svg>
                            </div>
                            <textarea name="deskripsi" 
                                      rows="4"
                                      class="w-full bg-white/5 border border-white/10 rounded-xl pl-12 pr-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-emerald-500/50 focus:ring-2 focus:ring-emerald-500/20 transition-all resize-none" 
                                      placeholder="Tambahkan catatan untuk transaksi ini...">{{ old('deskripsi') }}</textarea>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex flex-col sm:flex-row gap-3 pt-4">
                        <button type="submit" 
                                class="flex-1 bg-emerald-500 hover:bg-emerald-600 text-white font-semibold py-3 px-6 rounded-xl transition-all duration-300 hover:scale-105 shadow-lg shadow-emerald-500/30 flex items-center justify-center space-x-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>Simpan Transaksi</span>
                        </button>
                        
                        <a href="{{ route('transactions.index') }}" 
                           class="flex-1 sm:flex-initial bg-white/5 border border-white/10 hover:bg-white/10 text-white font-semibold py-3 px-6 rounded-xl transition-all duration-300 flex items-center justify-center space-x-2">
                            <span>Batal</span>
                        </a>
                    </div>

                </form>

            </div>

            <!-- Info Card -->
            <div class="mt-6 bg-blue-500/10 border border-blue-500/30 rounded-2xl p-4">
                <div class="flex items-start space-x-3">
                    <svg class="w-5 h-5 text-blue-400 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                    </svg>
                    <div>
                        <p class="text-blue-400 text-sm font-medium mb-1">Tips</p>
                        <p class="text-blue-300/80 text-xs">
                            <strong>Fitur Budget:</strong> Untuk transaksi "Uang Keluar", sistem akan mengecek apakah ada budget untuk kategori yang dipilih. 
                            Jika ada, progress budget akan otomatis terupdate setelah transaksi disimpan.
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <style>
        /* Custom date input styling for dark theme */
        input[type="date"]::-webkit-calendar-picker-indicator {
            filter: invert(1);
            cursor: pointer;
        }
        
        /* Make select dropdown dark */
        select, input, textarea {
            color-scheme: dark;
        }
    </style>

    <script>
        // Toggle Budget Info based on transaction type
        function toggleBudgetInfo() {
            const isExpense = document.getElementById('jenis_expense').checked;
            const kategori = document.getElementById('kategori').value;
            
            if (isExpense && kategori) {
                updateBudgetInfo();
            } else {
                document.getElementById('budgetInfo').classList.add('hidden');
            }
        }

        // Update Budget Info based on category
        async function updateBudgetInfo() {
            const kategori = document.getElementById('kategori').value;
            const isExpense = document.getElementById('jenis_expense').checked;
            const tanggal = document.getElementById('tanggal').value;
            
            const container = document.getElementById('budgetInfo');
            
            // Only show for expense transactions
            if (!isExpense || !kategori) {
                container.classList.add('hidden');
                return;
            }

            // Get year and month from date
            const dateObj = new Date(tanggal);
            const bulan = dateObj.getMonth() + 1; // JavaScript months are 0-indexed
            const tahun = dateObj.getFullYear();

            try {
                const response = await fetch(`/api/budget-info?kategori=${encodeURIComponent(kategori)}&bulan=${bulan}&tahun=${tahun}`);
                
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                
                const data = await response.json();
                
                if (data.exists) {
                    const percentage = (data.terpakai / data.jumlah) * 100;
                    const colorClass = percentage >= 100 ? 'bg-red-500/10 border-red-500/30 text-red-400' : 
                                      percentage >= 80 ? 'bg-yellow-500/10 border-yellow-500/30 text-yellow-400' : 
                                      'bg-emerald-500/10 border-emerald-500/30 text-emerald-400';
                    
                    const barColor = percentage >= 100 ? 'bg-red-500' : 
                                    percentage >= 80 ? 'bg-yellow-500' : 'bg-emerald-500';
                    
                    // Calculate after adding current nominal
                    const currentNominal = parseFloat(document.getElementById('nominal').value) || 0;
                    const newTerpakai = data.terpakai + currentNominal;
                    const newPercentage = (newTerpakai / data.jumlah) * 100;
                    
                    let warningText = '';
                    if (newPercentage >= 100) {
                        warningText = `<div class="mt-2 text-xs text-red-400">
                            ⚠️ Setelah transaksi ini, budget akan <strong>OVER LIMIT</strong>!
                        </div>`;
                    } else if (newPercentage >= 80) {
                        warningText = `<div class="mt-2 text-xs text-yellow-400">
                            ⚠️ Setelah transaksi ini, budget akan mencapai <strong>${newPercentage.toFixed(1)}%</strong>
                        </div>`;
                    }
                    
                    container.innerHTML = `
                        <div class="p-4 rounded-xl border ${colorClass}">
                            <div class="flex justify-between items-center mb-2">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                    </svg>
                                    <span class="text-sm font-semibold">Budget "${data.kategori}"</span>
                                </div>
                                <span class="text-sm font-bold">${percentage.toFixed(1)}%</span>
                            </div>
                            
                            <div class="text-xs opacity-90 mb-2">
                                Terpakai: <span class="font-semibold">Rp ${data.terpakai.toLocaleString('id-ID')}</span> / 
                                Budget: <span class="font-semibold">Rp ${data.jumlah.toLocaleString('id-ID')}</span>
                            </div>
                            
                            <div class="mb-1 bg-gray-700 rounded-full h-2">
                                <div class="h-2 rounded-full ${barColor}" 
                                     style="width: ${Math.min(percentage, 100)}%">
                                </div>
                            </div>
                            
                            <div class="text-xs mt-2 flex justify-between">
                                <span>Sisa: <span class="font-semibold">Rp ${(data.jumlah - data.terpakai).toLocaleString('id-ID')}</span></span>
                                <span>${currentNominal > 0 ? `+Rp ${currentNominal.toLocaleString('id-ID')}` : ''}</span>
                            </div>
                            
                            ${warningText}
                        </div>
                    `;
                    container.classList.remove('hidden');
                } else {
                    container.innerHTML = `
                        <div class="p-4 rounded-xl bg-blue-500/10 border border-blue-500/30 text-blue-400">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <div>
                                    <p class="text-sm font-semibold">Tidak ada budget untuk kategori ini</p>
                                    <p class="text-xs opacity-80 mt-1">Transaksi akan disimpan tanpa mempengaruhi budget.</p>
                                </div>
                            </div>
                        </div>
                    `;
                    container.classList.remove('hidden');
                }
            } catch (error) {
                console.error('Error fetching budget info:', error);
                container.innerHTML = `
                    <div class="p-4 rounded-xl bg-gray-500/10 border border-gray-500/30 text-gray-400 text-sm">
                        Tidak dapat memuat informasi budget.
                    </div>
                `;
                container.classList.remove('hidden');
            }
        }

        // Listen for nominal input changes
        document.getElementById('nominal').addEventListener('input', function() {
            if (document.getElementById('jenis_expense').checked) {
                setTimeout(updateBudgetInfo, 300);
            }
        });

        // Listen for date changes
        document.getElementById('tanggal').addEventListener('change', function() {
            if (document.getElementById('jenis_expense').checked) {
                setTimeout(updateBudgetInfo, 300);
            }
        });

        // Trigger on page load if expense is selected
        document.addEventListener('DOMContentLoaded', function() {
            if (document.getElementById('jenis_expense').checked) {
                setTimeout(updateBudgetInfo, 500);
            }
            
            // Set today's date if not already set
            if (!document.getElementById('tanggal').value) {
                const today = new Date().toISOString().split('T')[0];
                document.getElementById('tanggal').value = today;
            }
        });
    </script>

</x-app-layout>