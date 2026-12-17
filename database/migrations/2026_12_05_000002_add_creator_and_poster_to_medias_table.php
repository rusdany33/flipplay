<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('medias', function (Blueprint $table) {
            // Pemilik konten (creator yang mengunggah lewat Creator Studio)
            $table->foreignId('creator_id')->nullable()->after('id')
                ->constrained('penggunas')->nullOnDelete();
            // Path file poster di disk "public" (storage/app/public/posters/...)
            $table->string('poster_path')->nullable()->after('tahun_rilis');
        });
    }

    public function down(): void
    {
        Schema::table('medias', function (Blueprint $table) {
            $table->dropConstrainedForeignId('creator_id');
            $table->dropColumn('poster_path');
        });
    }
};
