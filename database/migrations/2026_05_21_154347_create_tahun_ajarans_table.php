<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration.
     */
    public function up(): void
    {
        Schema::create('tahun_ajarans', function (Blueprint $table) {
            $table->id();

            $table->string('tahun', 20);
            $table->enum('semester', ['Ganjil', 'Genap']);
            $table->enum('status', ['aktif', 'nonaktif'])->default('nonaktif');

            $table->timestamps();
        });
    }

    /**
     * Batalkan migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('tahun_ajarans');
    }
};