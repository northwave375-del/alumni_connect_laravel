<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kwitansi extends Model
{
    use HasFactory;

    protected $table = 'receipts';

    protected $fillable = [
        'payment_id',
        'no_kwitansi',
        'file_path',
        'tanggal_cetak'
    ];

    protected $casts = [
        'tanggal_cetak' => 'datetime',
    ];

    /**
     * Relasi ke pembayaran siswa
     */
    public function pembayaran()
    {
        return $this->belongsTo(PembayaranSiswa::class, 'payment_id');
    }

    /**
     * Get full file URL
     */
    public function getFileUrlAttribute()
    {
        return $this->file_path ? asset('storage/' . $this->file_path) : null;
    }

    /**
     * Check if file exists
     */
    public function getFileExistsAttribute()
    {
        return $this->file_path && file_exists(storage_path('app/public/' . $this->file_path));
    }
}
