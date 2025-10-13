<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\AlumniPayment;
use Carbon\Carbon;

class AlumniPaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get alumni users
        $alumni = User::where('role', 'alumni')->get();
        $admin = User::where('role', 'admin')->first();

        if ($alumni->isEmpty() || !$admin) {
            $this->command->info('No alumni or admin users found. Please run UserSeeder first.');
            return;
        }

        $paymentTypes = [
            'Iuran Bulanan',
            'Iuran Tahunan', 
            'Donasi',
            'Event/Kegiatan',
            'Sumbangan'
        ];

        $descriptions = [
            'Iuran Bulanan' => 'Iuran rutin bulanan alumni',
            'Iuran Tahunan' => 'Iuran tahunan untuk kegiatan alumni',
            'Donasi' => 'Donasi untuk pengembangan fasilitas',
            'Event/Kegiatan' => 'Pembayaran untuk mengikuti acara alumni',
            'Sumbangan' => 'Sumbangan untuk kegiatan sosial'
        ];

        $amounts = [
            'Iuran Bulanan' => 50000,
            'Iuran Tahunan' => 500000,
            'Donasi' => 1000000,
            'Event/Kegiatan' => 200000,
            'Sumbangan' => 300000
        ];

        foreach ($alumni as $alum) {
            // Create 3-5 payments per alumni
            $paymentCount = rand(3, 5);
            
            for ($i = 0; $i < $paymentCount; $i++) {
                $paymentType = $paymentTypes[array_rand($paymentTypes)];
                $status = ['Pending', 'Paid', 'Cancelled'][rand(0, 2)];
                $paymentDate = Carbon::now()->subDays(rand(1, 365));
                $dueDate = $paymentDate->copy()->addDays(30);
                
                $payment = AlumniPayment::create([
                    'alumni_id' => $alum->id,
                    'payment_type' => $paymentType,
                    'description' => $descriptions[$paymentType],
                    'amount' => $amounts[$paymentType] + rand(-50000, 100000), // Add some variation
                    'status' => $status,
                    'payment_method' => ['Transfer', 'Cash', 'E-Wallet'][rand(0, 2)],
                    'reference_number' => $status === 'Paid' ? 'REF' . rand(100000, 999999) : null,
                    'payment_date' => $status === 'Paid' ? $paymentDate : null,
                    'due_date' => $status === 'Pending' ? $dueDate : null,
                    'notes' => rand(0, 1) ? 'Catatan pembayaran ' . $paymentType : null,
                    'receipt_number' => $status === 'Paid' ? AlumniPayment::generateReceiptNumber() : null,
                    'processed_by' => $status === 'Paid' ? $admin->id : null,
                    'processed_at' => $status === 'Paid' ? $paymentDate : null,
                    'created_at' => $paymentDate,
                    'updated_at' => $paymentDate,
                ]);
            }
        }

        $this->command->info('Alumni payment sample data created successfully!');
    }
}
