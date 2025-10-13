<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jurusan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_jurusan',
        'kode_jurusan',
        'deskripsi',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Scope for active jurusan
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get alumni profiles that belong to this jurusan
     */
    public function alumniProfiles()
    {
        return $this->hasMany(AlumniProfile::class, 'jurusan', 'nama_jurusan');
    }
}
