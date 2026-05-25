<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            SchoolSeeder::class,
            UserSeeder::class,
            ClassSeeder::class,
            SubjectSeeder::class,
            TeacherSeeder::class,
            SubjectTeacherSeeder::class,
            StudentSeeder::class,
            AttendanceSeeder::class,
            ExamSeeder::class,
            GradeSeeder::class,
            FeeSeeder::class,
            PaymentSeeder::class,
            AssignmentSeeder::class,
            TimetableSeeder::class,
            LibraryBookSeeder::class,
            MessageSeeder::class,
            NotificationSeeder::class,
            ParentSeeder::class,
        ]);
    }
}
