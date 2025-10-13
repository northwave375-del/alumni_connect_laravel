<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class AlumniPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'alumni_id',
        'payment_type',
        'description',
        'amount',
        'status',
        'payment_method',
        'reference_number',
        'payment_date',
        'due_date',
        'notes',
        'receipt_number',
        'processed_by',
        'processed_at'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_date' => 'date',
        'due_date' => 'date',
        'processed_at' => 'datetime',
    ];

    /**
     * Relasi ke alumni (user)
     */
    public function alumni()
    {
        return $this->belongsTo(User::class, 'alumni_id');
    }

    /**
     * Relasi ke admin yang memproses
     */
    public function processedBy()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    /**
     * Scope untuk status paid
     */
    public function scopePaid($query)
    {
        return $query->where('status', 'Paid');
    }

    /**
     * Scope untuk status pending
     */
    public function scopePending($query)
    {
        return $query->where('status', 'Pending');
    }

    /**
     * Scope untuk status cancelled
     */
    public function scopeCancelled($query)
    {
        return $query->where('status', 'Cancelled');
    }

    /**
     * Scope berdasarkan tanggal
     */
    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('payment_date', [$startDate, $endDate]);
    }

    /**
     * Format amount ke rupiah
     */
    public function getFormattedAmountAttribute()
    {
        return 'Rp ' . number_format($this->amount, 0, ',', '.');
    }

    /**
     * Get status badge class
     */
    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'Paid' => 'bg-green-100 text-green-800',
            'Pending' => 'bg-yellow-100 text-yellow-800',
            'Cancelled' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800'
        };
    }

    /**
     * Check if payment is overdue
     */
    public function getIsOverdueAttribute()
    {
        return $this->due_date && $this->due_date->isPast() && $this->status !== 'Paid';
    }

    /**
     * Generate payment receipt number
     */
    public static function generateReceiptNumber()
    {
        $today = now()->format('Ymd');
        $count = self::whereDate('created_at', now())->count() + 1;
        
        return "ALM-{$today}-" . str_pad($count, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Convert number to Indonesian words
     */
    public function getTerbilangAttribute()
    {
        return $this->terbilang($this->amount);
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
