<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class PembayaranSiswa extends Model
{
    use HasFactory;

    protected $table = 'student_payments';

    protected $fillable = [
        'siswa_id',
        'payment_type_id',
        'tanggal_bayar',
        'jumlah',
        'status',
        'petugas_id',
        'catatan',
        'metode_bayar',
        'no_referensi'
    ];

    protected $casts = [
        'tanggal_bayar' => 'date',
        'jumlah' => 'decimal:2',
    ];

    /**
     * Relasi ke siswa (user)
     */
    public function siswa()
    {
        return $this->belongsTo(User::class, 'siswa_id');
    }

    /**
     * Relasi ke jenis pembayaran
     */
    public function jenisPembayaran()
    {
        return $this->belongsTo(JenisPembayaran::class, 'payment_type_id');
    }

    /**
     * Relasi ke petugas (user)
     */
    public function petugas()
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    /**
     * Relasi ke kwitansi
     */
    public function kwitansi()
    {
        return $this->hasOne(Kwitansi::class, 'payment_id');
    }

    /**
     * Scope untuk status lunas
     */
    public function scopeLunas($query)
    {
        return $query->where('status', 'Lunas');
    }

    /**
     * Scope untuk status belum lunas
     */
    public function scopeBelumLunas($query)
    {
        return $query->where('status', 'Belum Lunas');
    }

    /**
     * Scope berdasarkan tanggal
     */
    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('tanggal_bayar', [$startDate, $endDate]);
    }

    /**
     * Format jumlah ke rupiah
     */
    public function getFormattedJumlahAttribute()
    {
        return 'Rp ' . number_format($this->jumlah, 0, ',', '.');
    }

    /**
     * Get status badge class
     */
    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'Lunas' => 'bg-green-100 text-green-800',
            'Belum Lunas' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800'
        };
    }

    /**
     * Generate nomor kwitansi
     */
    public static function generateNoKwitansi()
    {
        $today = now()->format('Ymd');
        $count = self::whereDate('created_at', now())
                    ->whereHas('kwitansi')
                    ->count() + 1;
        
        return "KWT-{$today}-" . str_pad($count, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Convert number to words (Indonesian)
     */
    public function getTerbilangAttribute()
    {
        return $this->terbilang($this->jumlah);
    }

    /**
     * Convert number to Indonesian words
     */
    public static function terbilang($angka)
    {
        $angka = abs($angka);
        $huruf = [
            '', 'satu', 'dua', 'tiga', 'empat', 'lima', 'enam', 'tujuh', 'delapan', 'sembilan',
            'sepuluh', 'sebelas'
        ];
        
        $temp = '';
        
        if ($angka < 12) {
            $temp = ' ' . $huruf[$angka];
        } elseif ($angka < 20) {
            $temp = self::terbilang($angka - 10) . ' belas';
        } elseif ($angka < 100) {
            $temp = self::terbilang($angka / 10) . ' puluh' . self::terbilang($angka % 10);
        } elseif ($angka < 200) {
            $temp = ' seratus' . self::terbilang($angka - 100);
        } elseif ($angka < 1000) {
            $temp = self::terbilang($angka / 100) . ' ratus' . self::terbilang($angka % 100);
        } elseif ($angka < 2000) {
            $temp = ' seribu' . self::terbilang($angka - 1000);
        } elseif ($angka < 1000000) {
            $temp = self::terbilang($angka / 1000) . ' ribu' . self::terbilang($angka % 1000);
        } elseif ($angka < 1000000000) {
            $temp = self::terbilang($angka / 1000000) . ' juta' . self::terbilang($angka % 1000000);
        } elseif ($angka < 1000000000000) {
            $temp = self::terbilang($angka / 1000000000) . ' milyar' . self::terbilang(fmod($angka, 1000000000));
        } elseif ($angka < 1000000000000000) {
            $temp = self::terbilang($angka / 1000000000000) . ' trilyun' . self::terbilang(fmod($angka, 1000000000000));
        }
        
        return trim($temp);
    }
}
