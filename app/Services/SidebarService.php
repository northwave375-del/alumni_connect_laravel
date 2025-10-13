<?php

namespace App\Services;

use App\Models\User;
use App\Models\AlumniProfile;
use App\Models\PembayaranSiswa;
use App\Models\AlumniPayment;
use Illuminate\Support\Facades\Cache;

class SidebarService
{
    /**
     * Get sidebar menu data with counters
     */
    public static function getSidebarData(): array
    {
        return Cache::remember('sidebar.menu_data', 300, function () {
            return [
                'total_alumni' => self::getTotalAlumni(),
                'total_students_with_payments' => self::getTotalStudentsWithPayments(),
                'total_alumni_with_payments' => self::getTotalAlumniWithPayments(),
                'pending_payments' => self::getPendingPayments(),
                'overdue_payments' => self::getOverduePayments(),
            ];
        });
    }

    /**
     * Get total alumni count
     */
    public static function getTotalAlumni(): int
    {
        return Cache::remember('sidebar.total_alumni', 300, function () {
            return User::where('role', 'alumni')->count();
        });
    }

    /**
     * Get total students who have made payments
     */
    public static function getTotalStudentsWithPayments(): int
    {
        return Cache::remember('sidebar.students_with_payments', 300, function () {
            return PembayaranSiswa::distinct('siswa_id')->count('siswa_id');
        });
    }

    /**
     * Get total alumni who have made payments
     */
    public static function getTotalAlumniWithPayments(): int
    {
        return Cache::remember('sidebar.alumni_with_payments', 300, function () {
            return AlumniPayment::distinct('alumni_id')->count('alumni_id');
        });
    }

    /**
     * Get pending payments count
     */
    public static function getPendingPayments(): int
    {
        return Cache::remember('sidebar.pending_payments', 120, function () {
            return AlumniPayment::where('status', 'Pending')->count();
        });
    }

    /**
     * Get overdue payments count
     */
    public static function getOverduePayments(): int
    {
        return Cache::remember('sidebar.overdue_payments', 120, function () {
            return AlumniPayment::where('due_date', '<', now())
                ->where('status', '!=', 'Paid')
                ->count();
        });
    }

    /**
     * Clear sidebar cache
     */
    public static function clearCache(): void
    {
        $keys = [
            'sidebar.menu_data',
            'sidebar.total_alumni',
            'sidebar.students_with_payments',
            'sidebar.alumni_with_payments',
            'sidebar.pending_payments',
            'sidebar.overdue_payments',
        ];

        foreach ($keys as $key) {
            Cache::forget($key);
        }
    }

    /**
     * Get formatted counter for display
     */
    public static function formatCounter(int $count): string
    {
        if ($count >= 1000) {
            return number_format($count / 1000, 1) . 'K';
        }
        return (string) $count;
    }
}
