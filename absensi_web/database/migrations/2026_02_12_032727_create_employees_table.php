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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('division'); // Contoh: IT, Marketing, HRD
            $table->string('photo_path')->nullable(); // Lokasi file foto profil asli
            
            // PENTING: Kita pakai 'text' untuk menyimpan array vektor wajah (JSON)
            // Karena PostgreSQL sangat pintar menangani JSON.
            $table->text('face_embedding')->nullable(); 
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};