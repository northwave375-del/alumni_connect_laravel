<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('alumni_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alumni_id')->constrained('users')->onDelete('cascade');
            $table->string('payment_type'); // Iuran Bulanan, Donasi, Event, dll
            $table->string('description'); // Deskripsi pembayaran
            $table->decimal('amount', 15, 2); // Jumlah pembayaran
            $table->enum('status', ['Pending', 'Paid', 'Cancelled'])->default('Pending');
            $table->enum('payment_method', ['Cash', 'Transfer', 'E-Wallet', 'Credit Card'])->default('Transfer');
            $table->string('reference_number')->nullable(); // Nomor referensi transfer
            $table->date('payment_date')->nullable(); // Tanggal pembayaran
            $table->date('due_date')->nullable(); // Tanggal jatuh tempo
            $table->text('notes')->nullable(); // Catatan tambahan
            $table->string('receipt_number')->nullable(); // Nomor kwitansi
            $table->foreignId('processed_by')->nullable()->constrained('users'); // Admin yang memproses
            $table->timestamp('processed_at')->nullable(); // Waktu diproses
            $table->timestamps();
            
            $table->index(['alumni_id', 'status']);
            $table->index(['payment_date']);
            $table->index(['due_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alumni_payments');
    }
};
