<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Buat Akun Admin
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password123'), // Silakan ganti password ini
            'role' => 'admin',
            'nip_nuptk' => '198701012010011001', // Contoh NIP Admin
            'jabatan' => 'Super Admin',
            'mata_pelajaran' => null,
        ]);

        // 2. Buat Akun Guru (karena di web.php guru juga bisa akses /admin)
        User::create([
            'name' => 'Guru Pengajar',
            'email' => 'guru@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'guru',
            'nip_nuptk' => '199202022015022002',
            'jabatan' => 'Guru Utama',
            'mata_pelajaran' => 'Informatika',
        ]);

        // 3. Buat Akun Siswa (Opsional, untuk testing halaman depan)
        User::create([
            'name' => 'Siswa Test',
            'email' => 'siswa@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'siswa',
            'nis_nisn' => '2300112233',
            'kelas' => 'X-A',
            'jurusan' => 'Teknik Informatika',
        ]);
    }
}
