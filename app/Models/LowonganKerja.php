<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LowonganKerja extends Model
{
    use HasFactory;

    protected $table = 'lowongan_kerja';

    protected $fillable = [
        'judul',
        'perusahaan',
        'lokasi',
        'tipe_pekerjaan',
        'gaji_min',
        'gaji_max',
        'deskripsi',
        'requirements',
        'contact_email',
        'contact_phone',
        'deadline',
        'status',
        'gambar',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'deadline' => 'date',
            'gaji_min' => 'decimal:2',
            'gaji_max' => 'decimal:2',
        ];
    }

    // Relationships
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeClosed($query)
    {
        return $query->where('status', 'closed');
    }
}
