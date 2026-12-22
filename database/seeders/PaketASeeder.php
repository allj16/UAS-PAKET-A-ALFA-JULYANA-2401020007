<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Ruang;
use App\Models\Permintaan;
use Illuminate\Support\Facades\Hash;

class PaketASeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name' => 'admin', 'email' => 'admin@kampus.ac.id', 'password' => Hash::make('password'), 'role' => 'admin']);
        $p1 = User::create(['name' => 'pemohon_1', 'email' => 'pemohon1@kampus.ac.id', 'password' => Hash::make('password'), 'role' => 'pemohon']);
        $p2 = User::create(['name' => 'pemohon_2', 'email' => 'pemohon2@kampus.ac.id', 'password' => Hash::make('password'), 'role' => 'pemohon']);

        $rg1 = Ruang::create(['kode' => 'RG01', 'nama' => 'Lab Komputer']);
        $rg2 = Ruang::create(['kode' => 'RG02', 'nama' => 'Ruang Seminar']);

        Permintaan::create(['kode' => 'RS01', 'user_id' => $p1->id, 'ruang_id' => $rg1->id, 'catatan' => 'Praktikum jaringan', 'status' => 'menunggu']);
        Permintaan::create(['kode' => 'RS02', 'user_id' => $p2->id, 'ruang_id' => $rg2->id, 'catatan' => 'Seminar proposal', 'status' => 'menunggu']);
    }
}