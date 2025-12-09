<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        Student::firstOrCreate(
            ['nim' => '2021001'],
            [
                'nama' => 'Ahmad Syahrul',
                'jurusan' => 'Teknik Informatika',
                'angkatan' => '2021'
            ]
        );

        Student::firstOrCreate(
            ['nim' => '2021002'],
            [
                'nama' => 'Siti Nurhaliza',
                'jurusan' => 'Sistem Informasi',
                'angkatan' => '2021'
            ]
        );

        Student::firstOrCreate(
            ['nim' => '2020001'],
            [
                'nama' => 'Budi Santoso',
                'jurusan' => 'Teknik Elektro',
                'angkatan' => '2020'
            ]
        );

        Student::firstOrCreate(
            ['nim' => '2022001'],
            [
                'nama' => 'Maya Sari',
                'jurusan' => 'Manajemen',
                'angkatan' => '2022'
            ]
        );
    }
}