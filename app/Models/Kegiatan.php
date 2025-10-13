<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Kegiatan extends Model
{
    use HasFactory;

    protected $table = 'kegiatan';

    protected $fillable = [
        'judul',
        'deskripsi',
        'kategori',
        'tanggal_kegiatan',
        'waktu_mulai',
        'waktu_selesai',
        'lokasi',
        'kapasitas',
        'persyaratan',
        'contact_person',
        'gambar',
        'status',
        'created_by'
    ];

    protected $casts = [
        'tanggal_kegiatan' => 'date',
        'waktu_mulai' => 'datetime',
        'waktu_selesai' => 'datetime',
    ];

    /**
     * Scope for active kegiatan
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope for upcoming kegiatan
     */
    public function scopeUpcoming($query)
    {
        return $query->where('tanggal_kegiatan', '>=', Carbon::today());
    }

    /**
     * Get the user who created this kegiatan
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Check if kegiatan is upcoming
     */
    public function getIsUpcomingAttribute()
    {
        return $this->tanggal_kegiatan >= Carbon::today();
    }

    /**
     * Get formatted date
     */
    public function getFormattedDateAttribute()
    {
        return $this->tanggal_kegiatan ? $this->tanggal_kegiatan->format('d F Y') : null;
    }

    /**
     * Get formatted time
     */
    public function getFormattedTimeAttribute()
    {
        if ($this->waktu_mulai && $this->waktu_selesai) {
            return $this->waktu_mulai->format('H:i') . ' - ' . $this->waktu_selesai->format('H:i') . ' WIB';
        } elseif ($this->waktu_mulai) {
            return $this->waktu_mulai->format('H:i') . ' WIB';
        }
        return null;
    }
}
