<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('budgets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('kategori');
            $table->decimal('jumlah', 15, 2); // Budget amount
            $table->decimal('terpakai', 15, 2)->default(0); // Amount spent
            $table->string('periode')->default('monthly'); // monthly, yearly
            $table->integer('bulan')->nullable(); // 1-12
            $table->integer('tahun'); // 2024
            $table->string('warna')->nullable(); // Color for UI
            $table->text('deskripsi')->nullable();
            $table->timestamps();

            // Unique constraint: satu user satu kategori per bulan-tahun
            $table->unique(['user_id', 'kategori', 'bulan', 'tahun']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('budgets');
    }
};
