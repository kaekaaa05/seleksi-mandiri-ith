<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Tambahkan kolom nomor_peserta sebagai string unik
            $table->string('nomor_peserta')->unique()->after('id');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Pastikan kolom ini dihapus jika migrasi di-rollback
            $table->dropColumn('nomor_peserta');
        });
    }
};
