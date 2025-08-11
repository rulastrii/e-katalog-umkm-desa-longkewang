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
        Schema::create('abouts', function (Blueprint $table) {
            $table->id();                            // Primary key
            $table->string('title');                 // Judul halaman About
            $table->text('description');             // Deskripsi / konten About
            $table->string('image')->nullable();     // Nama file atau URL gambar (opsional)
            $table->string('email')->nullable();     // Email kontak (opsional)
            $table->string('phone')->nullable();     // Nomor telepon kontak (opsional)
            $table->string('address')->nullable();   // Alamat (opsional)
            $table->timestamps();                     // created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('abouts');
    }
};
