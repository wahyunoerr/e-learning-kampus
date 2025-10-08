<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $dosen = User::role('dosen')->first();

        Course::create([
            'name' => 'Pemrograman Web',
            'description' => 'Mata kuliah pemrograman web menggunakan Laravel',
            'lecturer_id' => $dosen->id,
        ]);

        Course::create([
            'name' => 'Basis Data',
            'description' => 'Mata kuliah tentang database management',
            'lecturer_id' => $dosen->id,
        ]);
    }
}
