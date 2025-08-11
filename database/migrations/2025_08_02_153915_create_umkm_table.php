<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('umkm', function (Blueprint $table) {
            $table->id();
            $table->string('nama_umkm', 100);
            $table->string('pemilik', 100);
            $table->text('deskripsi')->nullable();
            $table->text('alamat')->nullable();
            $table->string('no_wa', 20)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('foto_logo', 255)->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('umkm');
    }
};
