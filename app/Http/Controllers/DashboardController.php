<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Budget;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Carbon\Carbon;
use PDF;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();

        // ===== AMBIL DATA BUDGET UNTUK BULAN INI =====
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;

        $budgets = Budget::where('user_id', $userId)
            ->where('bulan', $currentMonth)
            ->where('tahun', $currentYear)
            ->orderBy('kategori')
            ->get();

        // Update terpakai dari transaksi aktual
        if ($budgets->count() > 0) {
            $this->updateBudgetTerpakai($budgets, $userId, $currentMonth, $currentYear);
        }
        // ============================================

        // Ambil parameter filter
        $periode = $request->get('periode', 'bulan');
        $selectedCategory = $request->get('kategori', '');

        // === FILTER TANGGAL BERDASARKAN PERIODE ===
        $dateFilter = $this->getDateRangeFilter($periode);

        // Query dasar untuk transaksi USER yg login dengan FILTER TANGGAL
        $query = Transaction::where('user_id', $userId)
            ->when($dateFilter['start'], function ($q) use ($dateFilter) {
                return $q->where('tanggal', '>=', $dateFilter['start']);
            })
            ->when($dateFilter['end'], function ($q) use ($dateFilter) {
                return $q->where('tanggal', '<=', $dateFilter['end']);
            });

        // Filter kategori
        if ($selectedCategory) {
            $query->where('kategori', $selectedCategory);
        }

        // Hitung total income & expense DALAM PERIODE TERPILIH
        $totalIncome = (clone $query)->where('jenis', 'income')->sum('nominal');
        $totalExpense = (clone $query)->where('jenis', 'expense')->sum('nominal');

        // === PERBANDINGAN MINGGUAN (HANYA UNTUK PERIODE HARI/MINGGU) ===
        $showWeeklyComparison = in_array($periode, ['hari', 'minggu']);
        $weekCurrentIncome = $weekCurrentExpense = $weekPrevIncome = $weekPrevExpense = 0;

        if ($showWeeklyComparison) {
            $currentWeekStart = Carbon::now()->startOfWeek();
            $currentWeekEnd   = Carbon::now()->endOfWeek();
            $previousWeekStart = Carbon::now()->subWeek()->startOfWeek();
            $previousWeekEnd   = Carbon::now()->subWeek()->endOfWeek();

            $weekCurrentIncome = Transaction::where('user_id', $userId)
                ->where('jenis', 'income')
                ->whereBetween('tanggal', [$currentWeekStart, $currentWeekEnd])
                ->when($selectedCategory, fn($q) => $q->where('kategori', $selectedCategory))
                ->sum('nominal');

            $weekCurrentExpense = Transaction::where('user_id', $userId)
                ->where('jenis', 'expense')
                ->whereBetween('tanggal', [$currentWeekStart, $currentWeekEnd])
                ->when($selectedCategory, fn($q) => $q->where('kategori', $selectedCategory))
                ->sum('nominal');

            $weekPrevIncome = Transaction::where('user_id', $userId)
                ->where('jenis', 'income')
                ->whereBetween('tanggal', [$previousWeekStart, $previousWeekEnd])
                ->when($selectedCategory, fn($q) => $q->where('kategori', $selectedCategory))
                ->sum('nominal');

            $weekPrevExpense = Transaction::where('user_id', $userId)
                ->where('jenis', 'expense')
                ->whereBetween('tanggal', [$previousWeekStart, $previousWeekEnd])
                ->when($selectedCategory, fn($q) => $q->where('kategori', $selectedCategory))
                ->sum('nominal');
        }

        // === PERBANDINGAN BULANAN (HANYA UNTUK PERIODE BULAN) ===
        $showMonthlyComparison = ($periode == 'bulan');
        $monthCurrentIncome = $monthCurrentExpense = $monthPrevIncome = $monthPrevExpense = 0;

        if ($showMonthlyComparison) {
            $currentMonthStart = Carbon::now()->startOfMonth();
            $currentMonthEnd   = Carbon::now()->endOfMonth();
            $previousMonthStart = Carbon::now()->subMonth()->startOfMonth();
            $previousMonthEnd   = Carbon::now()->subMonth()->endOfMonth();

            $monthCurrentIncome = Transaction::where('user_id', $userId)
                ->where('jenis', 'income')
                ->whereBetween('tanggal', [$currentMonthStart, $currentMonthEnd])
                ->when($selectedCategory, fn($q) => $q->where('kategori', $selectedCategory))
                ->sum('nominal');

            $monthCurrentExpense = Transaction::where('user_id', $userId)
                ->where('jenis', 'expense')
                ->whereBetween('tanggal', [$currentMonthStart, $currentMonthEnd])
                ->when($selectedCategory, fn($q) => $q->where('kategori', $selectedCategory))
                ->sum('nominal');

            $monthPrevIncome = Transaction::where('user_id', $userId)
                ->where('jenis', 'income')
                ->whereBetween('tanggal', [$previousMonthStart, $previousMonthEnd])
                ->when($selectedCategory, fn($q) => $q->where('kategori', $selectedCategory))
                ->sum('nominal');

            $monthPrevExpense = Transaction::where('user_id', $userId)
                ->where('jenis', 'expense')
                ->whereBetween('tanggal', [$previousMonthStart, $previousMonthEnd])
                ->when($selectedCategory, fn($q) => $q->where('kategori', $selectedCategory))
                ->sum('nominal');
        }

        // === CHART DATA ===
        $chartData = $this->getChartData($periode, $selectedCategory, $userId);

        // === AMBIL KATEGORI MILIK USER DENGAN FILTER YANG SAMA ===
        $categories = Transaction::where('user_id', $userId)
            ->when($dateFilter['start'], function ($q) use ($dateFilter) {
                return $q->where('tanggal', '>=', $dateFilter['start']);
            })
            ->when($dateFilter['end'], function ($q) use ($dateFilter) {
                return $q->where('tanggal', '<=', $dateFilter['end']);
            })
            ->distinct()
            ->pluck('kategori');

        // === TRANSAKSI TERBARU DENGAN FILTER KONSISTEN ===
        $recentTransactions = Transaction::where('user_id', $userId)
            ->when($dateFilter['start'], function ($q) use ($dateFilter) {
                return $q->where('tanggal', '>=', $dateFilter['start']);
            })
            ->when($dateFilter['end'], function ($q) use ($dateFilter) {
                return $q->where('tanggal', '<=', $dateFilter['end']);
            })
            ->when($selectedCategory, fn($q) => $q->where('kategori', $selectedCategory))
            ->latest()
            ->take(10)
            ->get();

        return view('dashboard', [
            'totalIncome' => $totalIncome ?? 0,
            'totalExpense' => $totalExpense ?? 0,
            'periode' => $periode,
            'selectedCategory' => $selectedCategory,
            'categories' => $categories,
            'recentTransactions' => $recentTransactions,
            'chartData' => $chartData,

            // Data perbandingan mingguan
            'weekCurrentIncome' => $weekCurrentIncome ?? 0,
            'weekCurrentExpense' => $weekCurrentExpense ?? 0,
            'weekPrevIncome' => $weekPrevIncome ?? 0,
            'weekPrevExpense' => $weekPrevExpense ?? 0,
            'showWeeklyComparison' => $showWeeklyComparison,

            // Data perbandingan bulanan
            'monthCurrentIncome' => $monthCurrentIncome ?? 0,
            'monthCurrentExpense' => $monthCurrentExpense ?? 0,
            'monthPrevIncome' => $monthPrevIncome ?? 0,
            'monthPrevExpense' => $monthPrevExpense ?? 0,
            'showMonthlyComparison' => $showMonthlyComparison,

            // === TAMBAHKAN INI ===
            'budgets' => $budgets,
        ]);
    }

    /**
     * Update terpakai for budgets based on actual transactions
     */
    private function updateBudgetTerpakai($budgets, $userId, $month, $year)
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
     * Get date range filter based on periode
     */
    private function getDateRangeFilter($periode)
    {
        $now = Carbon::now();

        switch ($periode) {
            case 'hari':
                return [
                    'start' => Carbon::now()->subDays(6)->startOfDay(),
                    'end' => Carbon::now()->endOfDay(),
                    'label' => '7 Hari Terakhir'
                ];

            case 'minggu':
                return [
                    'start' => Carbon::now()->subWeeks(7)->startOfWeek(),
                    'end' => Carbon::now()->endOfWeek(),
                    'label' => '8 Minggu Terakhir'
                ];

            case 'bulan':
                return [
                    'start' => Carbon::now()->subMonths(11)->startOfMonth(),
                    'end' => Carbon::now()->endOfMonth(),
                    'label' => '12 Bulan Terakhir'
                ];

            case 'tahun':
                return [
                    'start' => Carbon::now()->subYears(4)->startOfYear(),
                    'end' => Carbon::now()->endOfYear(),
                    'label' => '5 Tahun Terakhir'
                ];

            default:
                return [
                    'start' => null,
                    'end' => null,
                    'label' => 'Semua Data'
                ];
        }
    }

    private function getChartData($periode, $category = null, $userId)
    {
        $labels = [];
        $incomeData = [];
        $expenseData = [];

        $now = Carbon::now();

        switch ($periode) {
            case 'hari':
                // 7 hari terakhir
                for ($i = 6; $i >= 0; $i--) {
                    $date = Carbon::now()->subDays($i);
                    $labels[] = $date->format('d M');

                    $income = Transaction::where('user_id', $userId)
                        ->where('jenis', 'income')
                        ->whereDate('tanggal', $date)
                        ->when($category, function ($q) use ($category) {
                            return $q->where('kategori', $category);
                        })
                        ->sum('nominal');

                    $expense = Transaction::where('user_id', $userId)
                        ->where('jenis', 'expense')
                        ->whereDate('tanggal', $date)
                        ->when($category, function ($q) use ($category) {
                            return $q->where('kategori', $category);
                        })
                        ->sum('nominal');

                    $incomeData[] = $income;
                    $expenseData[] = $expense;
                }
                break;

            case 'minggu':
                // 8 minggu terakhir
                for ($i = 7; $i >= 0; $i--) {
                    $weekStart = Carbon::now()->subWeeks($i)->startOfWeek();
                    $weekEnd = Carbon::now()->subWeeks($i)->endOfWeek();
                    $labels[] = $weekStart->format('d M') . ' - ' . $weekEnd->format('d M');

                    $income = Transaction::where('user_id', $userId)
                        ->where('jenis', 'income')
                        ->whereBetween('tanggal', [$weekStart, $weekEnd])
                        ->when($category, function ($q) use ($category) {
                            return $q->where('kategori', $category);
                        })
                        ->sum('nominal');

                    $expense = Transaction::where('user_id', $userId)
                        ->where('jenis', 'expense')
                        ->whereBetween('tanggal', [$weekStart, $weekEnd])
                        ->when($category, function ($q) use ($category) {
                            return $q->where('kategori', $category);
                        })
                        ->sum('nominal');

                    $incomeData[] = $income;
                    $expenseData[] = $expense;
                }
                break;

            case 'bulan':
                // 12 bulan terakhir
                for ($i = 11; $i >= 0; $i--) {
                    $month = Carbon::now()->subMonths($i);
                    $labels[] = $month->format('M Y');

                    $monthStart = $month->copy()->startOfMonth();
                    $monthEnd = $month->copy()->endOfMonth();

                    $income = Transaction::where('user_id', $userId)
                        ->where('jenis', 'income')
                        ->whereBetween('tanggal', [$monthStart, $monthEnd])
                        ->when($category, function ($q) use ($category) {
                            return $q->where('kategori', $category);
                        })
                        ->sum('nominal');

                    $expense = Transaction::where('user_id', $userId)
                        ->where('jenis', 'expense')
                        ->whereBetween('tanggal', [$monthStart, $monthEnd])
                        ->when($category, function ($q) use ($category) {
                            return $q->where('kategori', $category);
                        })
                        ->sum('nominal');

                    $incomeData[] = $income;
                    $expenseData[] = $expense;
                }
                break;

            case 'tahun':
                // 5 tahun terakhir
                for ($i = 4; $i >= 0; $i--) {
                    $year = Carbon::now()->subYears($i);
                    $labels[] = $year->format('Y');

                    $yearStart = $year->copy()->startOfYear();
                    $yearEnd = $year->copy()->endOfYear();

                    $income = Transaction::where('user_id', $userId)
                        ->where('jenis', 'income')
                        ->whereBetween('tanggal', [$yearStart, $yearEnd])
                        ->when($category, function ($q) use ($category) {
                            return $q->where('kategori', $category);
                        })
                        ->sum('nominal');

                    $expense = Transaction::where('user_id', $userId)
                        ->where('jenis', 'expense')
                        ->whereBetween('tanggal', [$yearStart, $yearEnd])
                        ->when($category, function ($q) use ($category) {
                            return $q->where('kategori', $category);
                        })
                        ->sum('nominal');

                    $incomeData[] = $income;
                    $expenseData[] = $expense;
                }
                break;

            default:
                // Default: 12 bulan terakhir
                for ($i = 11; $i >= 0; $i--) {
                    $month = Carbon::now()->subMonths($i);
                    $labels[] = $month->format('M Y');

                    $monthStart = $month->copy()->startOfMonth();
                    $monthEnd = $month->copy()->endOfMonth();

                    $income = Transaction::where('user_id', $userId)
                        ->where('jenis', 'income')
                        ->whereBetween('tanggal', [$monthStart, $monthEnd])
                        ->when($category, function ($q) use ($category) {
                            return $q->where('kategori', $category);
                        })
                        ->sum('nominal');

                    $expense = Transaction::where('user_id', $userId)
                        ->where('jenis', 'expense')
                        ->whereBetween('tanggal', [$monthStart, $monthEnd])
                        ->when($category, function ($q) use ($category) {
                            return $q->where('kategori', $category);
                        })
                        ->sum('nominal');

                    $incomeData[] = $income;
                    $expenseData[] = $expense;
                }
                break;
        }

        return [
            'labels' => $labels,
            'income' => $incomeData,
            'expense' => $expenseData
        ];
    }

    public function exportPdf(Request $request)
    {
        $userId = Auth::id();
        $periode = $request->get('periode', 'bulan');
        $selectedCategory = $request->get('kategori', null);

        // Gunakan filter tanggal yang SAMA dengan dashboard
        $dateFilter = $this->getDateRangeFilter($periode);

        $query = Transaction::where('user_id', $userId)
            ->when($dateFilter['start'], function ($q) use ($dateFilter) {
                return $q->where('tanggal', '>=', $dateFilter['start']);
            })
            ->when($dateFilter['end'], function ($q) use ($dateFilter) {
                return $q->where('tanggal', '<=', $dateFilter['end']);
            })
            ->when($selectedCategory, function ($q) use ($selectedCategory) {
                return $q->where('kategori', $selectedCategory);
            });

        $transactions = $query->orderBy('tanggal', 'desc')->get();

        // Juga pass data filter untuk ditampilkan di PDF
        $pdf = PDF::loadView('dashboard_pdf', [
            'transactions' => $transactions,
            'periode' => $periode,
            'selectedCategory' => $selectedCategory,
            'dateFilter' => $dateFilter
        ]);

        return $pdf->download('laporan_transaksi.pdf');
    }
}
