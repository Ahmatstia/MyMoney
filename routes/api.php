<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/budget-info', function (Request $request) {
        $user = $request->user();
        $kategori = $request->query('kategori');
        $bulan = $request->query('bulan', now()->month);
        $tahun = $request->query('tahun', now()->year);

        if (!$kategori) {
            return response()->json(['exists' => false]);
        }

        $budget = \App\Models\Budget::where('user_id', $user->id)
            ->where('kategori', $kategori)
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->first();

        if ($budget) {
            return response()->json([
                'exists' => true,
                'kategori' => $budget->kategori,
                'jumlah' => (float) $budget->jumlah,
                'terpakai' => (float) $budget->terpakai,
                'sisa' => (float) ($budget->jumlah - $budget->terpakai)
            ]);
        }

        return response()->json(['exists' => false]);
    });
});

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
