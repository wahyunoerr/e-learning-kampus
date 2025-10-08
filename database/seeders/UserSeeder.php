<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Dr. Budi Santoso',
            'email' => 'dosen@teacher.com',
            'password' => bcrypt('password'),
            'nidn' => '1234567890',
            'alamat' => 'Jl. Kampus No. 1',
            'tgl_lahir' => '1980-05-15',
        ])->assignRole('dosen');

        User::create([
            'name' => 'Ahmad Student',
            'email' => 'mahasiswa@student.com',
            'password' => bcrypt('password'),
            'nim' => '2021001',
            'alamat' => 'Jl. Mahasiswa No. 1',
            'tgl_lahir' => '2003-08-20',
        ])->assignRole('mahasiswa');
    }
}
