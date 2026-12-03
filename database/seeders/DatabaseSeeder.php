<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Profile;
use App\Models\Skill;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Profile::create([
            'nama' => 'Ragiel Mahendra',
            'panggilan' => 'tenxi',
            'tagline_home' => 'Saya adalah mahasiswa yang sedang belajar pemrograman dan pembuatan website.',
            'profil_singkat' => 'Nama saya Ragiel Mahendra atau biasa dipanggil tenxi. Saya mahasiswa semester 3 yang sedang belajar tentang pemrograman, database, dan pembuatan website.',
            'riwayat_pendidikan' => 'Saya Bersekolah di SMK PGRI 20 JAKARTA Dengan jurusan TITL (Teknik Instalasi Tenaga Listrik) dan SMP Saya Bersekolah di SMP Islam Nurul Quran. Dan Kurang lebih riwayat pendidikan saya seperti itu, dan saya juga sedang menempuh pendidikan di Universitas Paramadina dengan jurusan Teknik Informatika.',
            'whatsapp' => '6283835366736',
            'email' => 'ragielmahendra@gmail.com',
            'foto' => 'profile.jpg',
        ]);

        $skills = [
            'HTML dan CSS',
            'Python',
            'C++',
            'Database MongoDB',
            'Pemrograman Berorientasi Objek',
        ];

        foreach ($skills as $skill) {
            Skill::create(['nama_keahlian' => $skill]);
        }
    }
}
