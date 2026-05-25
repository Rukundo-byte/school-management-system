<?php

namespace Database\Seeders;

use App\Models\Exam;
use Illuminate\Database\Seeder;

class ExamSeeder extends Seeder
{
    public function run(): void
    {
        Exam::insert([
            ['id' => 1, 'title' => 'Midterm Examination', 'type' => 'midterm', 'subject_id' => 1, 'class_id' => 1, 'school_id' => 1, 'date' => '2025-03-15', 'start_time' => '09:00', 'end_time' => '11:00', 'total_marks' => 100, 'passing_marks' => 40, 'status' => 'completed', 'created_at' => '2025-02-01 00:00:00', 'updated_at' => '2025-02-01 00:00:00'],
            ['id' => 2, 'title' => 'Final Examination', 'type' => 'final', 'subject_id' => 1, 'class_id' => 1, 'school_id' => 1, 'date' => '2025-06-20', 'start_time' => '09:00', 'end_time' => '12:00', 'total_marks' => 100, 'passing_marks' => 40, 'status' => 'upcoming', 'created_at' => '2025-02-01 00:00:00', 'updated_at' => '2025-02-01 00:00:00'],
            ['id' => 3, 'title' => 'Algebra Quiz 1', 'type' => 'quiz', 'subject_id' => 1, 'class_id' => 1, 'school_id' => 1, 'date' => '2025-02-10', 'start_time' => '10:00', 'end_time' => '10:45', 'total_marks' => 20, 'passing_marks' => 8, 'status' => 'completed', 'created_at' => '2025-01-20 00:00:00', 'updated_at' => '2025-01-20 00:00:00'],
            ['id' => 4, 'title' => 'Physics Midterm', 'type' => 'midterm', 'subject_id' => 3, 'class_id' => 1, 'school_id' => 1, 'date' => '2025-03-16', 'start_time' => '13:00', 'end_time' => '15:00', 'total_marks' => 100, 'passing_marks' => 40, 'status' => 'completed', 'created_at' => '2025-02-01 00:00:00', 'updated_at' => '2025-02-01 00:00:00'],
            ['id' => 5, 'title' => 'English Final Exam', 'type' => 'final', 'subject_id' => 5, 'class_id' => 3, 'school_id' => 1, 'date' => '2025-06-22', 'start_time' => '09:00', 'end_time' => '12:00', 'total_marks' => 100, 'passing_marks' => 40, 'status' => 'upcoming', 'created_at' => '2025-03-01 00:00:00', 'updated_at' => '2025-03-01 00:00:00'],
        ]);
    }
}
