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
        Schema::create('student_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('payment_type_id')->constrained('payment_types')->onDelete('cascade');
            $table->date('tanggal_bayar');
            $table->decimal('jumlah', 15, 2);
            $table->enum('status', ['Lunas', 'Belum Lunas', 'Cicilan'])->default('Belum Lunas');
            $table->foreignId('petugas_id')->constrained('users')->onDelete('cascade');
            $table->text('catatan')->nullable();
            $table->string('metode_bayar')->default('Tunai');
            $table->string('no_referensi')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_payments');
    }
};
