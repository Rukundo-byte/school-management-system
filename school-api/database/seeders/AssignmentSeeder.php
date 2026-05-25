<?php

namespace Database\Seeders;

use App\Models\Assignment;
use Illuminate\Database\Seeder;

class AssignmentSeeder extends Seeder
{
    public function run(): void
    {
        Assignment::insert([
            ['id' => 1, 'title' => 'Algebra Homework 5', 'description' => 'Complete exercises 1-20 from Chapter 5', 'subject_id' => 1, 'class_id' => 1, 'teacher_id' => 3, 'due_date' => '2025-04-10', 'total_marks' => 50, 'status' => 'active', 'created_at' => '2025-04-01 00:00:00', 'updated_at' => '2025-04-01 00:00:00'],
            ['id' => 2, 'title' => 'Physics Lab Report', 'description' => 'Write a lab report on the pendulum experiment', 'subject_id' => 3, 'class_id' => 1, 'teacher_id' => 3, 'due_date' => '2025-04-12', 'total_marks' => 100, 'status' => 'active', 'created_at' => '2025-04-02 00:00:00', 'updated_at' => '2025-04-02 00:00:00'],
            ['id' => 3, 'title' => 'English Essay', 'description' => "Write a 500-word essay on Shakespeare's Hamlet", 'subject_id' => 5, 'class_id' => 3, 'teacher_id' => 3, 'due_date' => '2025-04-15', 'total_marks' => 100, 'status' => 'active', 'created_at' => '2025-04-03 00:00:00', 'updated_at' => '2025-04-03 00:00:00'],
            ['id' => 4, 'title' => 'Geometry Project', 'description' => 'Create a geometric shapes model', 'subject_id' => 2, 'class_id' => 2, 'teacher_id' => 3, 'due_date' => '2025-04-08', 'total_marks' => 50, 'status' => 'closed', 'created_at' => '2025-03-20 00:00:00', 'updated_at' => '2025-03-20 00:00:00'],
        ]);
    }
}
