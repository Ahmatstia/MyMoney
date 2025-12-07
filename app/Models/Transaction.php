<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'tanggal',
        'jenis',
        'kategori',
        'nominal',
        'deskripsi'
    ];

    protected $casts = [
        'tanggal' => 'date',
        'nominal' => 'decimal:2',
    ];

    // Relationship dengan User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relationship dengan Budget
    public function budget()
    {
        return $this->belongsTo(Budget::class, 'kategori', 'kategori')
            ->where('user_id', $this->user_id);
    }

    // Scope untuk income
    public function scopeIncome($query)
    {
        return $query->where('jenis', 'income');
    }

    // Scope untuk expense
    public function scopeExpense($query)
    {
        return $query->where('jenis', 'expense');
    }

    // Accessor untuk formatted nominal
    public function getFormattedNominalAttribute()
    {
        return 'Rp ' . number_format($this->nominal, 0, ',', '.');
    }

    // Accessor untuk warna berdasarkan jenis
    public function getColorClassAttribute()
    {
        return $this->jenis === 'income' ? 'text-green-500' : 'text-red-500';
    }

    // Accessor untuk icon berdasarkan jenis
    public function getIconAttribute()
    {
        return $this->jenis === 'income' ? '↑' : '↓';
    }
}
