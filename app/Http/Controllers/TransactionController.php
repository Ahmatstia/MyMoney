<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Budget; // TAMBAHKAN INI
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon; // TAMBAHKAN INI

class TransactionController extends Controller
{
    /** 
     * Tampilkan semua transaksi user yang sedang login 
     */
    public function index()
    {
        $transactions = Transaction::where('user_id', Auth::id())
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('transactions.index', compact('transactions'));
    }

    /**
     * Form tambah transaksi
     */
    public function create(Request $request)
    {
        // Ambil kategori unik milik user
        $categories = Transaction::where('user_id', Auth::id())
            ->pluck('kategori')
            ->unique();

        // Ambil budget yang aktif untuk suggestion
        $activeBudgets = Budget::where('user_id', Auth::id())
            ->where('bulan', Carbon::now()->month)
            ->where('tahun', Carbon::now()->year)
            ->pluck('kategori')
            ->toArray();

        // Gabungkan dengan kategori dari request
        $prefillCategory = $request->get('kategori', '');

        return view('transactions.create', compact('categories', 'activeBudgets', 'prefillCategory'));
    }

    /**
     * Simpan transaksi baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'jenis' => 'required|in:income,expense',
            'kategori' => 'required|string|max:255',
            'nominal' => 'required|integer|min:1',
            'deskripsi' => 'nullable|string'
        ]);

        // Simpan transaksi
        $transaction = Transaction::create([
            'user_id' => Auth::id(),
            'tanggal' => $request->tanggal,
            'jenis' => $request->jenis,
            'kategori' => $request->kategori,
            'nominal' => $request->nominal,
            'deskripsi' => $request->deskripsi,
        ]);

        // 🔥 INTEGRASI BUDGET: Jika transaksi adalah PENGELUARAN
        if ($request->jenis == 'expense') {
            $budgetInfo = $this->updateBudgetOnTransaction($transaction, 'add');

            // Jika ada budget untuk kategori ini, beri feedback
            if ($budgetInfo && isset($budgetInfo['budget'])) {
                $percentage = ($budgetInfo['budget']->terpakai / $budgetInfo['budget']->jumlah) * 100;

                if ($percentage >= 100) {
                    session()->flash(
                        'budget_warning',
                        "⚠️ <strong>PERINGATAN!</strong> Budget '{$request->kategori}' sudah <span class='text-red-500'>OVER LIMIT</span>!"
                    );
                } elseif ($percentage >= 80) {
                    session()->flash(
                        'budget_warning',
                        "⚠️ Budget '{$request->kategori}' hampir habis (<span class='text-yellow-500'>" .
                            number_format($percentage, 1) . "% terpakai</span>)"
                    );
                } else {
                    session()->flash(
                        'budget_info',
                        "✅ Transaksi ditambahkan ke budget '{$request->kategori}'. " .
                            "Sisa: <span class='text-emerald-500'>Rp " .
                            number_format($budgetInfo['budget']->jumlah - $budgetInfo['budget']->terpakai, 0, ',', '.') .
                            "</span>"
                    );
                }
            }
        }

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil ditambahkan!');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transaction $transaction)
    {
        // Pastikan transaksi milik user
        if ($transaction->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses.');
        }

        // Ambil kategori unik milik user
        $categories = Transaction::where('user_id', Auth::id())
            ->pluck('kategori')
            ->unique();

        return view('transactions.edit', compact('transaction', 'categories'));
    }

    /**
     * Update transaksi
     */
    public function update(Request $request, Transaction $transaction)
    {
        // Pastikan transaksi milik user
        if ($transaction->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses.');
        }

        $request->validate([
            'tanggal' => 'required|date',
            'jenis' => 'required|in:income,expense',
            'kategori' => 'required|string|max:255',
            'nominal' => 'required|integer|min:1',
            'deskripsi' => 'nullable|string'
        ]);

        // 🔥 STEP 1: Kurangi dari budget LAMA (jika expense)
        if ($transaction->jenis == 'expense') {
            $this->updateBudgetOnTransaction($transaction, 'subtract');
        }

        // Simpan data lama untuk update budget nanti
        $oldData = $transaction->toArray();

        // 🔥 STEP 2: Update transaksi
        $transaction->update([
            'tanggal' => $request->tanggal,
            'jenis' => $request->jenis,
            'kategori' => $request->kategori,
            'nominal' => $request->nominal,
            'deskripsi' => $request->deskripsi,
        ]);

        // 🔥 STEP 3: Tambah ke budget BARU (jika expense)
        if ($request->jenis == 'expense') {
            $this->updateBudgetOnTransaction($transaction, 'add');
        }

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil diperbarui!');
    }

    /**
     * Hapus satu transaksi (dengan perlindungan user)
     */
    public function destroy(Transaction $transaction)
    {
        // Pastikan transaksi milik user
        if ($transaction->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses.');
        }

        // 🔥 INTEGRASI BUDGET: Kurangi dari budget sebelum hapus
        if ($transaction->jenis == 'expense') {
            $this->updateBudgetOnTransaction($transaction, 'subtract');
        }

        $transaction->delete();

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }

    /**
     * Hapus semua transaksi user yang sedang login
     */
    public function destroyAll()
    {
        // 🔥 INTEGRASI BUDGET: Reset semua budget terpakai sebelum hapus semua transaksi
        $userId = Auth::id();

        // Reset semua budget user
        Budget::where('user_id', $userId)->update(['terpakai' => 0]);

        // Hapus semua transaksi
        Transaction::where('user_id', $userId)->delete();

        return redirect()->route('transactions.index')
            ->with('success', 'Semua transaksi Anda berhasil dihapus.');
    }

    /**
     * 🔥 HELPER METHOD: Update budget based on transaction
     */
    private function updateBudgetOnTransaction(Transaction $transaction, $operation = 'add')
    {
        $userId = Auth::id();
        $tanggal = Carbon::parse($transaction->tanggal);

        // Cari budget dengan kategori yang sama di bulan transaksi
        $budget = Budget::where('user_id', $userId)
            ->where('kategori', $transaction->kategori)
            ->where('bulan', $tanggal->month)
            ->where('tahun', $tanggal->year)
            ->first();

        if ($budget) {
            if ($operation == 'add') {
                $budget->terpakai += $transaction->nominal;
            } elseif ($operation == 'subtract') {
                $budget->terpakai = max(0, $budget->terpakai - $transaction->nominal);
            }

            $budget->save();

            return [
                'budget' => $budget,
                'percentage' => ($budget->terpakai / $budget->jumlah) * 100
            ];
        }

        return null;
    }


    /**
     * Quick add transaction (for modal/AJAX)
     */
    public function quickStore(Request $request)
    {
        $request->validate([
            'jenis' => 'required|in:income,expense',
            'kategori' => 'required|string|max:255',
            'nominal' => 'required|integer|min:1',
            'deskripsi' => 'nullable|string|max:255'
        ]);

        $transaction = Transaction::create([
            'user_id' => Auth::id(),
            'tanggal' => now(),
            'jenis' => $request->jenis,
            'kategori' => $request->kategori,
            'nominal' => $request->nominal,
            'deskripsi' => $request->deskripsi,
        ]);

        // 🔥 INTEGRASI BUDGET: Jika transaksi adalah PENGELUARAN
        if ($request->jenis == 'expense') {
            $this->updateBudgetOnTransaction($transaction, 'add');
        }

        return response()->json([
            'success' => true,
            'message' => 'Transaksi berhasil ditambahkan!',
            'transaction' => $transaction
        ]);
    }
}
