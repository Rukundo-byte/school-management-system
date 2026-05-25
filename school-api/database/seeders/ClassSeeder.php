<?php

namespace Database\Seeders;

use App\Models\ClassModel;
use Illuminate\Database\Seeder;

class ClassSeeder extends Seeder
{
    public function run(): void
    {
        ClassModel::insert([
            [
                'id' => 1,
                'name' => 'Grade 10A',
                'grade' => 10,
                'section' => 'A',
                'school_id' => 1,
                'teacher_id' => 3,
                'room' => '101',
                'capacity' => 30,
                'student_count' => 25,
                'status' => 'active',
                'created_at' => '2025-01-10 00:00:00',
                'updated_at' => '2025-01-10 00:00:00',
            ],
            [
                'id' => 2,
                'name' => 'Grade 10B',
                'grade' => 10,
                'section' => 'B',
                'school_id' => 1,
                'teacher_id' => null,
                'room' => '102',
                'capacity' => 30,
                'student_count' => 28,
                'status' => 'active',
                'created_at' => '2025-01-10 00:00:00',
                'updated_at' => '2025-01-10 00:00:00',
            ],
            [
                'id' => 3,
                'name' => 'Grade 11A',
                'grade' => 11,
                'section' => 'A',
                'school_id' => 1,
                'teacher_id' => null,
                'room' => '201',
                'capacity' => 25,
                'student_count' => 20,
                'status' => 'active',
                'created_at' => '2025-01-10 00:00:00',
                'updated_at' => '2025-01-10 00:00:00',
            ],
        ]);
    }
}
