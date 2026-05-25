<?php

namespace Database\Seeders;

use App\Models\Subject;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        Subject::insert([
            ['id' => 1, 'name' => 'Algebra', 'code' => 'MATH101', 'school_id' => 1, 'teacher_id' => 3, 'class_id' => 1, 'credits' => 4, 'status' => 'active', 'created_at' => '2025-01-10 00:00:00', 'updated_at' => '2025-01-10 00:00:00'],
            ['id' => 2, 'name' => 'Geometry', 'code' => 'MATH102', 'school_id' => 1, 'teacher_id' => 3, 'class_id' => 2, 'credits' => 4, 'status' => 'active', 'created_at' => '2025-01-10 00:00:00', 'updated_at' => '2025-01-10 00:00:00'],
            ['id' => 3, 'name' => 'Physics', 'code' => 'SCI101', 'school_id' => 1, 'teacher_id' => null, 'class_id' => 1, 'credits' => 4, 'status' => 'active', 'created_at' => '2025-01-10 00:00:00', 'updated_at' => '2025-01-10 00:00:00'],
            ['id' => 4, 'name' => 'Chemistry', 'code' => 'SCI102', 'school_id' => 1, 'teacher_id' => null, 'class_id' => 2, 'credits' => 4, 'status' => 'active', 'created_at' => '2025-01-10 00:00:00', 'updated_at' => '2025-01-10 00:00:00'],
            ['id' => 5, 'name' => 'English Literature', 'code' => 'ENG101', 'school_id' => 1, 'teacher_id' => null, 'class_id' => 3, 'credits' => 3, 'status' => 'active', 'created_at' => '2025-01-10 00:00:00', 'updated_at' => '2025-01-10 00:00:00'],
            ['id' => 6, 'name' => 'World History', 'code' => 'HIST101', 'school_id' => 1, 'teacher_id' => null, 'class_id' => 3, 'credits' => 3, 'status' => 'inactive', 'created_at' => '2025-01-10 00:00:00', 'updated_at' => '2025-01-10 00:00:00'],
        ]);
    }
}
