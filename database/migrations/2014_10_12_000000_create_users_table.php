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
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            $table->string('name', 100);
            $table->string('email', 100)->unique();
            $table->string('password');

            $table->enum('role', ['admin', 'guru', 'siswa'])->default('siswa');
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');

            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Batalkan migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};