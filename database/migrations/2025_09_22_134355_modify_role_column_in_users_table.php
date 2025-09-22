<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // ubah ke varchar(20) atau enum yang lengkap
            $table->string('role', 20)->default('user')->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // kembalikan sesuai tipe awal (jika perlu)
            $table->string('role', 20)->default('user')->change();
        });
    }
};
