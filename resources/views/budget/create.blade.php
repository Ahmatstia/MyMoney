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
                    <h1 class="text-2xl sm:text-3xl font-bold mb-1">Buat Budget Baru</h1>
                    <p class="text-gray-500 text-xs sm:text-sm">Atur anggaran untuk kategori pengeluaran</p>
                </div>
                <a href="{{ route('budget.index') }}" 
                   class="bg-white/10 hover:bg-white/20 border border-white/20 text-white p-2 sm:px-4 sm:py-2 rounded-xl transition-all duration-300 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    <span class="hidden sm:inline text-sm font-medium">Kembali</span>
                </a>
            </div>

            <!-- Error Alert -->
            @if(session('error'))
            <div class="mb-6 bg-red-500/10 border border-red-500/20 rounded-xl p-4">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-red-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div>
                        <p class="text-red-400 font-medium">{{ session('error') }}</p>
                        <p class="text-red-400/80 text-sm mt-1">
                            <a href="{{ route('budget.index') }}" class="underline hover:no-underline">
                                Lihat budget yang sudah ada
                            </a>
                        </p>
                    </div>
                </div>
            </div>
            @endif

            <!-- Form Card -->
            <div class="max-w-2xl mx-auto">
                <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-4 sm:p-6">
                    <form action="{{ route('budget.store') }}" method="POST" id="budgetForm">
                        @csrf
                        
                        <!-- Hidden input untuk kategori -->
                        <input type="hidden" name="kategori" id="hiddenKategori" value="{{ old('kategori') }}">

                        <!-- Kategori Input -->
                        <div class="mb-6">
                            <label class="block text-sm font-semibold text-gray-300 mb-2">
                                Kategori
                                <span class="text-red-400">*</span>
                            </label>
                            
                            <!-- Input kategori sederhana -->
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                    </svg>
                                </div>
                                <input type="text" 
                                       name="kategori_input" 
                                       id="kategori_input"
                                       value="{{ old('kategori_input', $prefillKategori) }}"
                                       class="w-full bg-white/5 border border-white/10 rounded-xl pl-12 pr-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-emerald-500/50 focus:ring-2 focus:ring-emerald-500/20 transition-all" 
                                       placeholder="Contoh: Makan, Transport, Hiburan"
                                       required>
                            </div>
                            <p class="text-xs text-gray-400 mt-1">
                                Masukkan nama kategori untuk budget Anda
                            </p>
                            @error('kategori')
                                <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Jumlah Budget -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-300 mb-2">
                                Jumlah Budget
                                <span class="text-red-400">*</span>
                            </label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400">Rp</span>
                                <input type="number" name="jumlah" required min="1000" step="1000"
                                       value="{{ old('jumlah') }}"
                                       class="pl-12 w-full bg-slate-900 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-emerald-500/50 transition-colors"
                                       placeholder="0">
                            </div>
                            <div class="flex flex-wrap gap-2 mt-2">
                                <button type="button" onclick="setAmount(50000)" 
                                        class="text-xs bg-white/10 hover:bg-white/20 px-3 py-1 rounded-lg transition">
                                    50K
                                </button>
                                <button type="button" onclick="setAmount(100000)" 
                                        class="text-xs bg-white/10 hover:bg-white/20 px-3 py-1 rounded-lg transition">
                                    100K
                                </button>
                                <button type="button" onclick="setAmount(500000)" 
                                        class="text-xs bg-white/10 hover:bg-white/20 px-3 py-1 rounded-lg transition">
                                    500K
                                </button>
                                <button type="button" onclick="setAmount(1000000)" 
                                        class="text-xs bg-white/10 hover:bg-white/20 px-3 py-1 rounded-lg transition">
                                    1M
                                </button>
                            </div>
                            @error('jumlah')
                                <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Warna -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-300 mb-2">
                                Warna Kategori
                            </label>
                            <div class="grid grid-cols-8 gap-2">
                                @foreach([
                                    'bg-red-500', 'bg-orange-500', 'bg-yellow-500', 'bg-emerald-500',
                                    'bg-blue-500', 'bg-purple-500', 'bg-pink-500', 'bg-indigo-500'
                                ] as $color)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="warna" value="{{ $color }}" 
                                               class="hidden peer" 
                                               {{ old('warna', 'bg-blue-500') == $color ? 'checked' : '' }}>
                                        <div class="w-8 h-8 {{ $color }} rounded-lg peer-checked:ring-2 ring-white ring-offset-2 ring-offset-slate-900"></div>
                                    </label>
                                @endforeach
                            </div>
                            <p class="text-xs text-gray-400 mt-1">
                                Pilih warna untuk identifikasi visual
                            </p>
                        </div>

                        <!-- Deskripsi -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-300 mb-2">
                                Deskripsi (Opsional)
                            </label>
                            <textarea name="deskripsi" rows="3"
                                      class="w-full bg-slate-900 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-emerald-500/50 transition-colors resize-none"
                                      placeholder="Contoh: Budget untuk makan sehari-hari, transportasi kerja, dll.">{{ old('deskripsi') }}</textarea>
                            <p class="text-xs text-gray-400 mt-1">
                                Maksimal 500 karakter
                            </p>
                        </div>

                        <!-- QUICK TRANSACTION SECTION -->
                        <div class="mb-6 p-4 bg-blue-500/10 border border-blue-500/20 rounded-xl">
                            <div class="flex items-center gap-3 mb-3">
                                <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                                <h3 class="font-semibold">Quick Start</h3>
                            </div>
                            
                            <p class="text-sm text-gray-300 mb-3">
                                Mau langsung tambah transaksi untuk budget ini? (Opsional)
                            </p>
                            
                            <div class="flex items-center gap-3 mb-3">
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" id="enableQuickTransaction" 
                                           class="rounded text-emerald-500 focus:ring-emerald-500">
                                    <span class="text-sm">Ya, tambahkan transaksi pertama</span>
                                </label>
                            </div>
                            
                            <!-- Quick Transaction Form (Hidden by default) -->
                            <div id="quickTransactionForm" class="hidden space-y-3">
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="text-xs text-gray-400 mb-1 block">Nominal</label>
                                        <input type="number" name="quick_nominal" 
                                               class="w-full bg-slate-900 border border-white/10 rounded-lg px-3 py-2 text-sm"
                                               placeholder="Rp">
                                    </div>
                                    <div>
                                        <label class="text-xs text-gray-400 mb-1 block">Tanggal</label>
                                        <input type="date" name="quick_tanggal" 
                                               value="{{ date('Y-m-d') }}"
                                               class="w-full bg-slate-900 border border-white/10 rounded-lg px-3 py-2 text-sm">
                                    </div>
                                </div>
                                <div>
                                    <label class="text-xs text-gray-400 mb-1 block">Deskripsi (opsional)</label>
                                    <input type="text" name="quick_deskripsi" 
                                           placeholder="Contoh: Isi bensin ke SPBU, makan siang, dll."
                                           class="w-full bg-slate-900 border border-white/10 rounded-lg px-3 py-2 text-sm">
                                </div>
                                <p class="text-xs text-blue-400">
                                    💡 Transaksi ini akan otomatis terhubung dengan budget yang Anda buat.
                                </p>
                            </div>
                        </div>

                        <!-- Info Budget Period -->
                        <div class="mb-6 p-4 bg-slate-900/50 border border-white/10 rounded-xl">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="font-medium text-sm">Periode Budget</p>
                                    <p class="text-xs text-gray-400">Budget berlaku untuk:</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-semibold">{{ \Carbon\Carbon::now()->translatedFormat('F Y') }}</p>
                                    <p class="text-xs text-gray-400">Bulan ini</p>
                                </div>
                            </div>
                            <div class="mt-3 text-xs text-gray-400 bg-black/30 p-2 rounded-lg">
                                💡 <strong>Cara pakai:</strong> Buat transaksi dengan <strong>kategori yang sama</strong> 
                                untuk menggunakan budget ini.
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="flex flex-col sm:flex-row gap-3">
                            <a href="{{ route('budget.index') }}"
                               class="flex-1 bg-white/10 hover:bg-white/20 border border-white/20 text-white px-6 py-3 rounded-xl text-sm font-medium transition-all duration-300 flex items-center justify-center">
                                Batal
                            </a>
                            <button type="submit"
                                    class="flex-1 bg-emerald-500/20 border border-emerald-500/30 text-emerald-400 px-6 py-3 rounded-xl text-sm font-medium hover:bg-emerald-500/30 transition-all duration-300 flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Simpan Budget
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Tips Section -->
                <div class="mt-6 bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-4">
                    <div class="flex items-center gap-3 mb-3">
                        <svg class="w-5 h-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <h3 class="font-semibold">Tips Menggunakan Budget</h3>
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-start gap-2">
                            <div class="w-6 h-6 bg-emerald-500/20 rounded-full flex items-center justify-center mt-0.5">
                                <span class="text-emerald-400 text-xs">1</span>
                            </div>
                            <div>
                                <p class="text-sm font-medium">Buat budget untuk kategori tertentu</p>
                                <p class="text-xs text-gray-400">Contoh: "Makanan" Rp 500.000</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-2">
                            <div class="w-6 h-6 bg-emerald-500/20 rounded-full flex items-center justify-center mt-0.5">
                                <span class="text-emerald-400 text-xs">2</span>
                            </div>
                            <div>
                                <p class="text-sm font-medium">Buat transaksi dengan kategori yang sama</p>
                                <p class="text-xs text-gray-400">Saat makan siang, pilih kategori "Makanan"</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-2">
                            <div class="w-6 h-6 bg-emerald-500/20 rounded-full flex items-center justify-center mt-0.5">
                                <span class="text-emerald-400 text-xs">3</span>
                            </div>
                            <div>
                                <p class="text-sm font-medium">Lihat progress otomatis di dashboard</p>
                                <p class="text-xs text-gray-400">Budget akan menunjukkan sisa dana secara real-time</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        // Quick amount buttons
        function setAmount(amount) {
            document.querySelector('input[name="jumlah"]').value = amount;
        }

        // Toggle quick transaction form
        document.getElementById('enableQuickTransaction').addEventListener('change', function(e) {
            const quickForm = document.getElementById('quickTransactionForm');
            if (e.target.checked) {
                quickForm.classList.remove('hidden');
            } else {
                quickForm.classList.add('hidden');
            }
        });

        // Copy kategori_input to hiddenKategori before submit
        document.getElementById('budgetForm').addEventListener('submit', function(e) {
            const kategoriInput = document.getElementById('kategori_input').value.trim();
            const hiddenKategori = document.getElementById('hiddenKategori');
            
            if (!kategoriInput) {
                e.preventDefault();
                alert('Silakan masukkan nama kategori');
                return false;
            }
            
            // Set nilai ke hidden input
            hiddenKategori.value = kategoriInput;
            
            // Validasi jumlah
            const jumlah = document.querySelector('input[name="jumlah"]').value;
            if (!jumlah || parseInt(jumlah) < 1000) {
                e.preventDefault();
                alert('Jumlah budget minimal Rp 1.000');
                return false;
            }
            
            // Validasi quick transaction jika diaktifkan
            const enableQuick = document.getElementById('enableQuickTransaction').checked;
            if (enableQuick) {
                const quickNominal = document.querySelector('input[name="quick_nominal"]').value;
                if (!quickNominal || parseInt(quickNominal) < 1) {
                    e.preventDefault();
                    alert('Masukkan nominal transaksi pertama');
                    return false;
                }
            }
            
            return true;
        });

        // Auto-fill kategori jika ada prefill dari URL
        @if($prefillKategori)
            document.addEventListener('DOMContentLoaded', function() {
                document.getElementById('kategori_input').value = '{{ $prefillKategori }}';
            });
        @endif

        // Format amount input
        document.querySelector('input[name="jumlah"]')?.addEventListener('input', function(e) {
            this.value = this.value.replace(/\D/g, '');
        });
    </script>
</x-app-layout>