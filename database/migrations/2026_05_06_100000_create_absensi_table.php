<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi database untuk membuat tabel absensi.
     */
    public function up(): void
    {
        Schema::create('absensi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            
            // Absen Masuk (Clock In)
            $table->time('clock_in_time')->nullable();
            $table->string('clock_in_photo')->nullable();
            $table->decimal('clock_in_latitude', 10, 8)->nullable();
            $table->decimal('clock_in_longitude', 11, 8)->nullable();
            $table->string('clock_in_status')->nullable(); // Tepat Waktu, Terlambat
            $table->decimal('clock_in_accuracy', 8, 2)->nullable();
            
            // Absen Pulang (Clock Out)
            $table->time('clock_out_time')->nullable();
            $table->string('clock_out_photo')->nullable();
            $table->decimal('clock_out_latitude', 10, 8)->nullable();
            $table->decimal('clock_out_longitude', 11, 8)->nullable();
            $table->string('clock_out_status')->nullable(); // Pulang Awal, Tepat Waktu
            $table->decimal('clock_out_accuracy', 8, 2)->nullable();
            
            // Laporan Aktivitas dan Status Kehadiran
            $table->text('activity_report')->nullable();
            $table->enum('status', ['hadir', 'izin', 'sakit', 'alfa'])->default('alfa');
            $table->boolean('is_mocked')->default(false); // Deteksi GPS palsu
            
            // Pengajuan Izin
            $table->text('izin_reason')->nullable();
            $table->string('izin_photo')->nullable();
            $table->date('izin_start_date')->nullable();
            $table->date('izin_end_date')->nullable();
            $table->foreignId('izin_verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('izin_status', ['menunggu', 'disetujui', 'ditolak'])->nullable();
            $table->text('izin_verification_note')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Batalkan migrasi database.
     */
    public function down(): void
    {
        Schema::dropIfExists('absensi');
    }
};
