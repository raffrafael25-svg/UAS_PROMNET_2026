<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('studio', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_studio_id')
                  ->constrained('kategori_studio')
                  ->cascadeOnDelete();
            $table->string('nama_studio', 150);
            $table->unsignedInteger('kapasitas')->default(5);
            $table->text('fasilitas');
            $table->unsignedInteger('harga_per_sesi');
            $table->unsignedInteger('stok_slot')->default(0);
            $table->string('gambar')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('studio');
    }
};