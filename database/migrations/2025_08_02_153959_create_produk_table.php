<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('produk', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('umkm_id')->nullable();
            $table->unsignedBigInteger('kategori_id')->nullable();
            $table->string('nama_produk', 100);
            $table->text('deskripsi')->nullable();
            $table->integer('harga')->default(0);
            $table->string('foto_produk')->nullable();
            $table->integer('stok')->default(0);
            $table->timestamps();

            $table->foreign('umkm_id')->references('id')->on('umkm')->onDelete('cascade');
            $table->foreign('kategori_id')->references('id')->on('kategori_produk')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};
