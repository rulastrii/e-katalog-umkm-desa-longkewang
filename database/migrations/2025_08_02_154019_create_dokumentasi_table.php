<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('dokumentasi', function (Blueprint $table) {
            $table->id();
            $table->string('judul', 100);
            $table->text('isi')->nullable();
            $table->date('tanggal')->nullable();
            $table->string('foto')->nullable();
            $table->timestamps(); // otomatis buat created_at dan updated_at

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumentasi');
    }
};
