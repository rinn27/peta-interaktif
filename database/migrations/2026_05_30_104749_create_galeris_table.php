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
        Schema::create('galeris', function (Blueprint $table) {
            $table->id();
            $table->string('foto'); // Path foto
            $table->enum('status', ['pending', 'disetujui', 'ditolak'])->default('pending');

            // Relasi ke tabel users
            $table->foreignId('user_id')
                ->nullable()                          // user boleh null
                ->constrained('user')               // referensi ke tabel users
                ->nullOnDelete();

            $table->foreignId('destination_id')
                ->nullable()
                ->constrained('destination')
                ->nullOnDelete();
                
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('galeris');
    }
};