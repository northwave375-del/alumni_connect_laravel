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
        Schema::create('kegiatan', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->text('deskripsi');
            $table->string('kategori')->nullable();
            $table->date('tanggal_kegiatan');
            $table->time('waktu_mulai')->nullable();
            $table->time('waktu_selesai')->nullable();
            $table->string('lokasi')->nullable();
            $table->integer('kapasitas')->nullable();
            $table->text('persyaratan')->nullable();
            $table->text('contact_person')->nullable();
            $table->string('gambar')->nullable();
            $table->enum('status', ['active', 'inactive', 'cancelled'])->default('active');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            // Indexes for better performance
            $table->index(['status', 'tanggal_kegiatan']);
            $table->index('kategori');
            $table->index('created_by');

            // Foreign key constraint
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kegiatan');
    }
};
