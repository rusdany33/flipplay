<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media_pengguna', function (Blueprint $table) {
            $table->foreignId('media_id')->constrained('medias')->onDelete('cascade');
            $table->foreignId('pengguna_id')->constrained('penggunas')->onDelete('cascade');
            $table->timestamps();

            $table->unique(['media_id', 'pengguna_id']); // Mencegah duplikat relasi
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media_pengguna');
    }
};
