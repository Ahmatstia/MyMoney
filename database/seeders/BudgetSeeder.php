<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Budget;
use App\Models\User;

class BudgetSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();

        if ($user) {
            Budget::create([
                'user_id' => $user->id,
                'kategori' => 'Makanan',
                'jumlah' => 2000000,
                'terpakai' => 1500000,
                'periode' => 'monthly',
                'bulan' => now()->month,
                'tahun' => now()->year,
                'warna' => 'bg-red-500',
                'deskripsi' => 'Budget untuk makan sehari-hari',
            ]);

            Budget::create([
                'user_id' => $user->id,
                'kategori' => 'Transportasi',
                'jumlah' => 1000000,
                'terpakai' => 800000,
                'periode' => 'monthly',
                'bulan' => now()->month,
                'tahun' => now()->year,
                'warna' => 'bg-blue-500',
                'deskripsi' => 'Bensin, parkir, transport online',
            ]);

            Budget::create([
                'user_id' => $user->id,
                'kategori' => 'Hiburan',
                'jumlah' => 500000,
                'terpakai' => 300000,
                'periode' => 'monthly',
                'bulan' => now()->month,
                'tahun' => now()->year,
                'warna' => 'bg-green-500',
                'deskripsi' => 'Nonton, makan di luar, hobi',
            ]);
        }
    }
}
