<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisPembayaran extends Model
{
    use HasFactory;

    protected $table = 'payment_types';

    protected $fillable = [
        'nama_jenis',
        'nominal',
        'keterangan',
        'kategori',
        'is_active'
    ];

    protected $casts = [
        'nominal' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    /**
     * Relasi ke pembayaran siswa
     */
    public function pembayaranSiswa()
    {
        return $this->hasMany(PembayaranSiswa::class);
    }

    /**
     * Scope untuk jenis pembayaran aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope berdasarkan kategori
     */
    public function scopeByKategori($query, $kategori)
    {
        return $query->where('kategori', $kategori);
    }

    /**
     * Format nominal ke rupiah
     */
    public function getFormattedNominalAttribute()
    {
        return 'Rp ' . number_format($this->nominal, 0, ',', '.');
    }
}
