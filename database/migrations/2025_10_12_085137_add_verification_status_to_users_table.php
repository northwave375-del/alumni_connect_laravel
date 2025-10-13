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
        Schema::table('users', function (Blueprint $table) {
            $table->enum('verification_status', ['pending', 'verified', 'rejected'])
                  ->default('pending')
                  ->after('email_verified_at')
                  ->comment('Status verifikasi akun alumni oleh admin');
            
            $table->text('rejection_reason')
                  ->nullable()
                  ->after('verification_status')
                  ->comment('Alasan penolakan jika status rejected');
            
            $table->timestamp('verified_at')
                  ->nullable()
                  ->after('rejection_reason')
                  ->comment('Tanggal verifikasi oleh admin');
            
            $table->unsignedBigInteger('verified_by')
                  ->nullable()
                  ->after('verified_at')
                  ->comment('ID admin yang melakukan verifikasi');
            
            // Add foreign key constraint for verified_by
            $table->foreign('verified_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['verified_by']);
            $table->dropColumn([
                'verification_status',
                'rejection_reason', 
                'verified_at',
                'verified_by'
            ]);
        });
    }
};
