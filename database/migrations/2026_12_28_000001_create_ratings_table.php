<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ratings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengguna_id')->constrained('penggunas')->onDelete('cascade');
            $table->foreignId('media_id')->constrained('medias')->onDelete('cascade');
            $table->unsignedTinyInteger('nilai'); // 1 sampai 5
            $table->timestamps();

            $table->unique(['pengguna_id', 'media_id']); // Satu pengguna, satu rating per media
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ratings');
    }
};
