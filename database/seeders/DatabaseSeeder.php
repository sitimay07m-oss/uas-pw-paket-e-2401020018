<?php

namespace Database\Seeders;

use App\Models\JenisSurat;
use App\Models\Permintaan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $sandi = Hash::make('Uas12345!');

        // Tiga akun uji (password di-hash). Peran ditetapkan lewat forceCreate.
        User::forceCreate(['name' => 'admin', 'email' => 'admin@uas.test', 'password' => $sandi, 'role' => 'admin']);
        $p1 = User::forceCreate(['name' => 'pemohon_1', 'email' => 'pemohon1@uas.test', 'password' => $sandi, 'role' => 'pemohon']);
        $p2 = User::forceCreate(['name' => 'pemohon_2', 'email' => 'pemohon2@uas.test', 'password' => $sandi, 'role' => 'pemohon']);

        $js01 = JenisSurat::create(['kode' => 'JS01', 'nama' => 'Surat Aktif Kuliah']);
        $js02 = JenisSurat::create(['kode' => 'JS02', 'nama' => 'Surat Pengantar Penelitian']);

        // Dua permintaan awal berstatus menunggu.
        $r1 = new Permintaan(['kode' => 'SR01', 'jenis_surat_id' => $js01->id, 'catatan' => 'Keperluan administrasi beasiswa', 'status' => 'menunggu']);
        $r1->user_id = $p1->id;
        $r1->save();

        $r2 = new Permintaan(['kode' => 'SR02', 'jenis_surat_id' => $js02->id, 'catatan' => 'Penelitian skripsi', 'status' => 'menunggu']);
        $r2->user_id = $p2->id;
        $r2->save();
    }
}
