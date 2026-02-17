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
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke tabel employees. 
            // onDelete('cascade') artinya jika pegawai dihapus, data absensinya ikut hilang.
            $table->foreignId('employee_id')->constrained('employees')->onDelete('cascade');
            
            $table->timestamp('check_in')->nullable();  // Jam Masuk
            $table->timestamp('check_out')->nullable(); // Jam Pulang
            
            $table->string('photo_in')->nullable();  // Bukti Foto Masuk
            $table->string('photo_out')->nullable(); // Bukti Foto Pulang
            
            // Lokasi GPS (Latitude & Longitude)
            $table->double('latitude')->nullable();
            $table->double('longitude')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};