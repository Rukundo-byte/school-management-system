<?php

namespace Database\Seeders;

use App\Models\Grade;
use Illuminate\Database\Seeder;

class GradeSeeder extends Seeder
{
    public function run(): void
    {
        Grade::insert([
            ['id' => 1, 'student_id' => 1, 'subject_id' => 1, 'exam_id' => 1, 'class_id' => 1, 'score' => 85, 'total_marks' => 100, 'grade' => 'A', 'remarks' => 'Excellent performance', 'created_at' => '2025-03-20 00:00:00', 'updated_at' => '2025-03-20 00:00:00'],
            ['id' => 2, 'student_id' => 2, 'subject_id' => 1, 'exam_id' => 1, 'class_id' => 1, 'score' => 72, 'total_marks' => 100, 'grade' => 'B', 'remarks' => 'Good work', 'created_at' => '2025-03-20 00:00:00', 'updated_at' => '2025-03-20 00:00:00'],
            ['id' => 3, 'student_id' => 1, 'subject_id' => 1, 'exam_id' => 3, 'class_id' => 1, 'score' => 18, 'total_marks' => 20, 'grade' => 'A', 'remarks' => 'Perfect quiz score', 'created_at' => '2025-02-15 00:00:00', 'updated_at' => '2025-02-15 00:00:00'],
            ['id' => 4, 'student_id' => 1, 'subject_id' => 3, 'exam_id' => 4, 'class_id' => 1, 'score' => 78, 'total_marks' => 100, 'grade' => 'B+', 'remarks' => 'Above average', 'created_at' => '2025-03-20 00:00:00', 'updated_at' => '2025-03-20 00:00:00'],
            ['id' => 5, 'student_id' => 3, 'subject_id' => 5, 'exam_id' => 5, 'class_id' => 3, 'score' => 0, 'total_marks' => 100, 'grade' => null, 'remarks' => 'Pending', 'created_at' => '2025-06-22 00:00:00', 'updated_at' => '2025-06-22 00:00:00'],
        ]);
    }
}
