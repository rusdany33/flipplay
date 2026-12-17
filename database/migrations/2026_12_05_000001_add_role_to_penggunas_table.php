<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penggunas', function (Blueprint $table) {
            // Role pengguna: "user" (penonton biasa) atau "creator" (boleh akses Creator Studio)
            $table->enum('role', ['user', 'creator'])->default('user')->after('password');
        });
    }

    public function down(): void
    {
        Schema::table('penggunas', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
