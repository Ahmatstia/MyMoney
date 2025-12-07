<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class BudgetController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $userId = Auth::id();
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;

        // Ambil budget bulan ini
        $budgets = Budget::where('user_id', $userId)
            ->where('bulan', $currentMonth)
            ->where('tahun', $currentYear)
            ->orderBy('kategori')
            ->get();

        // Update terpakai dari transaksi aktual
        $this->updateTerpakai($budgets, $userId, $currentMonth, $currentYear);

        // Ambil SEMUA kategori dari transaksi user
        $allCategories = Transaction::where('user_id', $userId)
            ->where('jenis', 'expense')
            ->select('kategori')
            ->distinct()
            ->pluck('kategori')
            ->toArray();

        // Ambil kategori yang sudah ada budget bulan ini
        $existingCategories = $budgets->pluck('kategori')->toArray();

        // Filter kategori yang belum ada budget bulan ini
        $kategoriTanpaBudget = collect($allCategories)
            ->filter(function ($kategori) use ($existingCategories) {
                return !in_array($kategori, $existingCategories);
            })
            ->values();

        // Statistik
        $totalBudget = $budgets->sum('jumlah');
        $totalTerpakai = $budgets->sum('terpakai');
        $totalSisa = $totalBudget - $totalTerpakai;

        // Untuk compatibility dengan view lama
        $categories = $kategoriTanpaBudget;

        return view('budget.index', compact(
            'budgets',
            'kategoriTanpaBudget',
            'categories',
            'totalBudget',
            'totalTerpakai',
            'totalSisa'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $userId = Auth::id();
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;

        // Kategori default - GUNAKAN COLLECTION
        $defaultCategories = collect([
            'Makanan & Minuman',
            'Transportasi',
            'Hiburan & Liburan',
            'Belanja',
            'Tagihan (Listrik, Air, Internet)',
            'Kesehatan',
            'Pendidikan',
            'Investasi & Tabungan',
            'Fashion & Kecantikan',
            'Hobi',
            'Hewan Peliharaan',
            'Lain-lain'
        ]);

        // Kategori dari transaksi user
        $userCategories = Transaction::where('user_id', $userId)
            ->where('jenis', 'expense')
            ->pluck('kategori')
            ->unique()
            ->toArray();

        // Kategori yang sudah ada budget bulan ini
        $existingCategories = Budget::where('user_id', $userId)
            ->where('bulan', $currentMonth)
            ->where('tahun', $currentYear)
            ->pluck('kategori')
            ->toArray();

        // Filter out categories yang sudah ada budget
        $availableCategories = $defaultCategories
            ->merge($userCategories)
            ->filter(function ($category) use ($existingCategories) {
                return !in_array($category, $existingCategories);
            })
            ->unique()
            ->sort()
            ->values();

        return view('budget.create', [
            'categories' => $availableCategories,
            'defaultCategories' => $defaultCategories,
            'prefillKategori' => $request->get('kategori', '')
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi
        $validated = $request->validate([
            'kategori' => 'required|string|max:255',
            'jumlah' => 'required|numeric|min:1000',
            'warna' => 'nullable|string|max:50',
            'deskripsi' => 'nullable|string|max:500',
        ]);

        $userId = Auth::id();
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;

        // Normalize kategori
        $kategori = trim($validated['kategori']);

        // Cek apakah budget sudah ada
        $existingBudget = Budget::where('user_id', $userId)
            ->where('kategori', $kategori)
            ->where('bulan', $currentMonth)
            ->where('tahun', $currentYear)
            ->first();

        if ($existingBudget) {
            return redirect()->back()
                ->withInput()
                ->with('error', "Budget untuk kategori '{$kategori}' sudah ada untuk bulan ini.");
        }

        // Buat budget baru
        try {
            $budgetData = [
                'user_id' => $userId,
                'kategori' => $kategori,
                'jumlah' => $validated['jumlah'],
                'terpakai' => 0,
                'periode' => 'monthly',
                'bulan' => $currentMonth,
                'tahun' => $currentYear,
                'warna' => $validated['warna'] ?? $this->generateRandomColor(),
                'deskripsi' => $validated['deskripsi'] ?? null,
            ];

            $budget = Budget::create($budgetData);

            // Jika user memilih untuk tambah transaksi cepat
            if ($request->has('quick_nominal') && $request->quick_nominal > 0) {
                Transaction::create([
                    'user_id' => $userId,
                    'tanggal' => $request->quick_tanggal ?? now()->format('Y-m-d'),
                    'jenis' => 'expense',
                    'kategori' => $kategori,
                    'nominal' => $request->quick_nominal,
                    'deskripsi' => $request->quick_deskripsi ?? "Transaksi awal untuk budget {$kategori}",
                ]);

                // Update budget terpakai
                $budget->terpakai = $request->quick_nominal;
                $budget->save();

                return redirect()->route('budget.index')
                    ->with('success', "Budget '{$kategori}' dibuat dengan transaksi pertama!")
                    ->with('info', 'Transaksi telah ditambahkan ke budget ini.');
            }

            return redirect()->route('budget.index')
                ->with('success', "Budget '{$kategori}' berhasil dibuat!")
                ->with('info', 'Buat transaksi dengan kategori yang sama untuk menggunakan budget ini.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Budget $budget)
    {
        if ($budget->user_id !== Auth::id()) {
            abort(403);
        }

        $userId = Auth::id();

        // Get transactions for this budget category
        $transactions = Transaction::where('user_id', $userId)
            ->where('kategori', $budget->kategori)
            ->where('jenis', 'expense')
            ->whereMonth('tanggal', $budget->bulan)
            ->whereYear('tanggal', $budget->tahun)
            ->orderBy('tanggal', 'desc')
            ->get();

        // Update terpakai
        $this->updateTerpakai([$budget], $userId, $budget->bulan, $budget->tahun);

        return view('budget.show', compact('budget', 'transactions'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Budget $budget)
    {
        if ($budget->user_id !== Auth::id()) {
            abort(403);
        }

        return view('budget.edit', compact('budget'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Budget $budget)
    {
        if ($budget->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'jumlah' => 'required|numeric|min:1000',
            'warna' => 'nullable|string|max:50',
            'deskripsi' => 'nullable|string|max:500',
        ]);

        $budget->update([
            'jumlah' => $request->jumlah,
            'warna' => $request->warna ?? $budget->warna,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('budget.index')
            ->with('success', 'Budget berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Budget $budget)
    {
        if ($budget->user_id !== Auth::id()) {
            abort(403);
        }

        $budget->delete();

        return redirect()->route('budget.index')
            ->with('success', 'Budget berhasil dihapus!');
    }

    /**
     * Update terpakai for budgets based on actual transactions
     */
    private function updateTerpakai($budgets, $userId, $month, $year)
    {
        foreach ($budgets as $budget) {
            $terpakai = Transaction::where('user_id', $userId)
                ->where('kategori', $budget->kategori)
                ->where('jenis', 'expense')
                ->whereMonth('tanggal', $month)
                ->whereYear('tanggal', $year)
                ->sum('nominal');

            $budget->terpakai = $terpakai;
            $budget->save();
        }
    }

    /**
     * Generate random color for budget
     */
    private function generateRandomColor()
    {
        $colors = [
            'bg-blue-500',
            'bg-green-500',
            'bg-yellow-500',
            'bg-red-500',
            'bg-purple-500',
            'bg-pink-500',
            'bg-indigo-500',
            'bg-teal-500',
        ];

        return $colors[array_rand($colors)];
    }
}
