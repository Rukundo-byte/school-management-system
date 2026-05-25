<?php

namespace Database\Seeders;

use App\Models\TimetableEntry;
use Illuminate\Database\Seeder;

class TimetableSeeder extends Seeder
{
    public function run(): void
    {
        TimetableEntry::insert([
            ['id' => 1, 'class_id' => 1, 'subject_id' => 1, 'teacher_id' => 3, 'day_of_week' => 'monday', 'start_time' => '08:00', 'end_time' => '09:00', 'room' => '101', 'created_at' => '2025-01-15 00:00:00', 'updated_at' => '2025-01-15 00:00:00'],
            ['id' => 2, 'class_id' => 1, 'subject_id' => 3, 'teacher_id' => 3, 'day_of_week' => 'monday', 'start_time' => '09:00', 'end_time' => '10:00', 'room' => '102', 'created_at' => '2025-01-15 00:00:00', 'updated_at' => '2025-01-15 00:00:00'],
            ['id' => 3, 'class_id' => 1, 'subject_id' => 1, 'teacher_id' => 3, 'day_of_week' => 'tuesday', 'start_time' => '08:00', 'end_time' => '09:00', 'room' => '101', 'created_at' => '2025-01-15 00:00:00', 'updated_at' => '2025-01-15 00:00:00'],
            ['id' => 4, 'class_id' => 1, 'subject_id' => 4, 'teacher_id' => 3, 'day_of_week' => 'wednesday', 'start_time' => '10:00', 'end_time' => '11:00', 'room' => '103', 'created_at' => '2025-01-15 00:00:00', 'updated_at' => '2025-01-15 00:00:00'],
            ['id' => 5, 'class_id' => 2, 'subject_id' => 2, 'teacher_id' => 3, 'day_of_week' => 'monday', 'start_time' => '08:00', 'end_time' => '09:00', 'room' => '201', 'created_at' => '2025-01-15 00:00:00', 'updated_at' => '2025-01-15 00:00:00'],
            ['id' => 6, 'class_id' => 3, 'subject_id' => 5, 'teacher_id' => 3, 'day_of_week' => 'tuesday', 'start_time' => '09:00', 'end_time' => '10:30', 'room' => '301', 'created_at' => '2025-01-15 00:00:00', 'updated_at' => '2025-01-15 00:00:00'],
        ]);
    }
}
