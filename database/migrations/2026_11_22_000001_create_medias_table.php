<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medias', function (Blueprint $table) {
            $table->id();
            $table->string('judul', 255);
            $table->enum('jenis', ['film', 'series', 'anime', 'dokumentasi', 'lainnya']);
            $table->string('genre', 100)->nullable();
            $table->text('deskripsi')->nullable();
            $table->integer('tahun_rilis')->nullable();
            $table->timestamps();

            $table->unique('judul'); // Validasi duplikat judul
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medias');
    }
};
