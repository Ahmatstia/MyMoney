<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Budget extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'kategori',
        'jumlah',
        'terpakai',
        'periode',
        'bulan',
        'tahun',
        'warna',
        'deskripsi'
    ];

    protected $casts = [
        'jumlah' => 'decimal:2',
        'terpakai' => 'decimal:2',
        'bulan' => 'integer',
        'tahun' => 'integer',
    ];

    // Relationship dengan User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Accessor untuk persentase penggunaan
    public function getPersentaseAttribute()
    {
        if ($this->jumlah == 0) {
            return 0;
        }

        $percentage = ($this->terpakai / $this->jumlah) * 100;
        return min(100, $percentage); // Maksimal 100%
    }

    // Accessor untuk warna berdasarkan persentase
    public function getColorClassAttribute()
    {
        $percentage = $this->persentase;

        if ($percentage >= 100) {
            return 'bg-red-500';
        } elseif ($percentage >= 80) {
            return 'bg-orange-500';
        } elseif ($percentage >= 50) {
            return 'bg-yellow-500';
        } else {
            return 'bg-green-500';
        }
    }

    // Accessor untuk sisa budget
    public function getSisaAttribute()
    {
        return $this->jumlah - $this->terpakai;
    }

    // Scope untuk bulan ini
    public function scopeBulanIni($query)
    {
        return $query->where('bulan', now()->month)
            ->where('tahun', now()->year);
    }

    // Scope untuk user tertentu
    public function scopeUntukUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }
}
