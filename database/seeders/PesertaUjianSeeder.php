<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PesertaUjianSeeder extends Seeder
{
    public function run(): void
    {
        // >>> TAMBAHKAN BARIS INI <<<
        // Ini akan menghapus SEMUA data dari tabel users sebelum seeding
        DB::table('users')->truncate();

        // Data Uji Coba untuk Login Peserta Ujian
        DB::table('users')->insert([
            [
                'name' => 'Peserta Uji Sukses',
                'nomor_peserta' => '2025-SM-001',
                'email' => 'peserta.sm001@ith.ac.id', // Ini akan dimasukkan dengan aman
                'password' => Hash::make('password123'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // AKUN UJI COBA KEDUA
            [
                'name' => 'Peserta Uji Kedua',
                'nomor_peserta' => '2025-SM-002',
                'email' => 'peserta.sm002@ith.ac.id',
                'password' => Hash::make('test456'), // Password mentah: test456
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
