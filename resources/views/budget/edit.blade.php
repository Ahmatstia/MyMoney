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
                    <h1 class="text-2xl sm:text-3xl font-bold mb-1">Edit Budget</h1>
                    <p class="text-gray-500 text-xs sm:text-sm">Perbarui anggaran {{ $budget->kategori }}</p>
                </div>
                <a href="{{ route('budget.show', $budget) }}" 
                   class="bg-white/10 hover:bg-white/20 border border-white/20 text-white p-2 sm:px-4 sm:py-2 rounded-xl transition-all duration-300 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    <span class="hidden sm:inline text-sm font-medium">Kembali</span>
                </a>
            </div>

            <!-- Form Card -->
            <div class="max-w-2xl mx-auto">
                <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-4 sm:p-6">
                    <form action="{{ route('budget.update', $budget) }}" method="POST">
                        @csrf @method('PUT')

                        <!-- Kategori (Readonly) -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-300 mb-2">
                                Kategori
                            </label>
                            <div class="relative">
                                <input type="text" value="{{ $budget->kategori }}"
                                       class="w-full bg-slate-900 border border-white/10 rounded-xl px-4 py-3 text-gray-400"
                                       readonly>
                                <div class="absolute right-3 top-1/2 transform -translate-y-1/2">
                                    <span class="text-xs bg-blue-500/20 text-blue-400 px-2 py-1 rounded">
                                        Tidak dapat diubah
                                    </span>
                                </div>
                            </div>
                            <p class="text-xs text-gray-400 mt-1">
                                Kategori tidak dapat diubah setelah dibuat
                            </p>
                        </div>

                        <!-- Jumlah Budget -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-300 mb-2">
                                Jumlah Budget Baru
                            </label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400">Rp</span>
                                <input type="number" name="jumlah" required min="1000" step="1000"
                                       value="{{ old('jumlah', $budget->jumlah) }}"
                                       class="pl-12 w-full bg-slate-900 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-emerald-500/50 transition-colors"
                                       placeholder="0">
                            </div>
                            <div class="flex justify-between text-sm mt-2">
                                <span class="text-gray-400">Saat ini: Rp {{ number_format($budget->jumlah,0,',','.') }}</span>
                                <span class="text-emerald-400">Terpakai: Rp {{ number_format($budget->terpakai,0,',','.') }}</span>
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
                                               class="hidden peer" {{ ($budget->warna ?: 'bg-blue-500') == $color ? 'checked' : '' }}>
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
                                Deskripsi
                            </label>
                            <textarea name="deskripsi" rows="3"
                                      class="w-full bg-slate-900 border border-white/10 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-emerald-500/50 transition-colors resize-none"
                                      placeholder="Contoh: Budget untuk makan sehari-hari, transportasi kerja, dll.">{{ old('deskripsi', $budget->deskripsi) }}</textarea>
                            <p class="text-xs text-gray-400 mt-1">
                                Maksimal 500 karakter
                            </p>
                        </div>

                        <!-- Current Status -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-300 mb-2">
                                Status Saat Ini
                            </label>
                            <div class="bg-black/20 rounded-xl p-4">
                                <div class="flex items-center justify-between mb-3">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 {{ $budget->warna ?? 'bg-blue-500/20' }} rounded-xl flex items-center justify-center">
                                            <svg class="w-5 h-5 {{ $budget->warna ? str_replace('bg-', 'text-', $budget->warna) : 'text-blue-400' }}" 
                                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="font-medium">{{ $budget->kategori }}</p>
                                            <p class="text-xs text-gray-400">{{ number_format($budget->persentase, 1) }}% terpakai</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm font-bold {{ $budget->sisa >= 0 ? 'text-emerald-400' : 'text-red-400' }}">
                                            {{ $budget->sisa >= 0 ? 'Rp ' . number_format($budget->sisa,0,',','.') : 'Defisit Rp ' . number_format(abs($budget->sisa),0,',','.') }}
                                        </p>
                                        <p class="text-xs text-gray-400">Sisa</p>
                                    </div>
                                </div>
                                <div class="w-full bg-gray-800 rounded-full h-2">
                                    <div class="h-2 rounded-full {{ $budget->persentase >= 100 ? 'bg-red-500' : ($budget->persentase >= 80 ? 'bg-yellow-500' : 'bg-emerald-500') }}"
                                         style="width: {{ min($budget->persentase, 100) }}%">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="flex flex-col sm:flex-row gap-3">
                            <button type="button" onclick="window.history.back()"
                                    class="flex-1 bg-white/10 hover:bg-white/20 border border-white/20 text-white px-6 py-3 rounded-xl text-sm font-medium transition-all duration-300">
                                Batal
                            </button>
                            <button type="submit"
                                    class="flex-1 bg-emerald-500/20 border border-emerald-500/30 text-emerald-400 px-6 py-3 rounded-xl text-sm font-medium hover:bg-emerald-500/30 transition-all duration-300 flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Warning Section -->
                <div class="mt-6 bg-yellow-500/10 backdrop-blur-sm border border-yellow-500/20 rounded-2xl p-4">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-yellow-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                        </svg>
                        <div>
                            <h3 class="font-semibold text-yellow-400 mb-1">Peringatan</h3>
                            <ul class="space-y-1 text-sm text-gray-300">
                                <li>• Mengurangi budget mungkin menyebabkan status "Over Budget"</li>
                                <li>• Pastikan budget baru cukup untuk sisa bulan ini</li>
                                <li>• Transaksi yang sudah tercatat tidak akan terpengaruh</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        // Format amount while typing
        document.querySelector('input[name="jumlah"]')?.addEventListener('input', function(e) {
            const value = e.target.value.replace(/\D/g, '');
            e.target.value = value;
        });

        // Auto-suggest budget amount
        document.addEventListener('DOMContentLoaded', function() {
            const currentAmount = {{ $budget->terpakai }};
            const inputField = document.querySelector('input[name="jumlah"]');
            
            // Suggest minimum amount based on already spent
            if (inputField && currentAmount > 0) {
                const suggestedAmount = Math.max(currentAmount, 1000);
                inputField.placeholder = `Minimal Rp ${suggestedAmount.toLocaleString('id-ID')}`;
                inputField.min = suggestedAmount;
            }
        });
    </script>
</x-app-layout>