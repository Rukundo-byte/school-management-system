<?php

namespace Database\Seeders;

use App\Models\Attendance;
use Illuminate\Database\Seeder;

class AttendanceSeeder extends Seeder
{
    public function run(): void
    {
        Attendance::insert([
            ['id' => 1, 'student_id' => 1, 'class_id' => 1, 'subject_id' => 1, 'date' => '2025-04-01', 'status' => 'present', 'remarks' => '', 'created_at' => '2025-04-01 08:00:00', 'updated_at' => '2025-04-01 08:00:00'],
            ['id' => 2, 'student_id' => 2, 'class_id' => 1, 'subject_id' => 1, 'date' => '2025-04-01', 'status' => 'present', 'remarks' => '', 'created_at' => '2025-04-01 08:00:00', 'updated_at' => '2025-04-01 08:00:00'],
            ['id' => 3, 'student_id' => 3, 'class_id' => 2, 'subject_id' => 3, 'date' => '2025-04-01', 'status' => 'absent', 'remarks' => 'Sick', 'created_at' => '2025-04-01 08:00:00', 'updated_at' => '2025-04-01 08:00:00'],
            ['id' => 4, 'student_id' => 1, 'class_id' => 1, 'subject_id' => 1, 'date' => '2025-04-02', 'status' => 'late', 'remarks' => 'Traffic', 'created_at' => '2025-04-02 08:00:00', 'updated_at' => '2025-04-02 08:00:00'],
            ['id' => 5, 'student_id' => 2, 'class_id' => 1, 'subject_id' => 1, 'date' => '2025-04-02', 'status' => 'present', 'remarks' => '', 'created_at' => '2025-04-02 08:00:00', 'updated_at' => '2025-04-02 08:00:00'],
            ['id' => 6, 'student_id' => 4, 'class_id' => 2, 'subject_id' => 4, 'date' => '2025-04-02', 'status' => 'excused', 'remarks' => 'Doctor appointment', 'created_at' => '2025-04-02 08:00:00', 'updated_at' => '2025-04-02 08:00:00'],
        ]);
    }
}
