<?php

namespace Database\Seeders;

use App\Models\Notification;
use Illuminate\Database\Seeder;

class NotificationSeeder extends Seeder
{
    public function run(): void
    {
        Notification::insert([
            ['id' => 1, 'user_id' => 2, 'type' => 'attendance', 'title' => 'Attendance Marked', 'message' => 'Attendance for Grade 10A has been marked for today.', 'read' => false, 'created_at' => '2025-04-04 08:00:00', 'updated_at' => '2025-04-04 08:00:00'],
            ['id' => 2, 'user_id' => 2, 'type' => 'payment', 'title' => 'Payment Received', 'message' => 'Alice Johnson has completed tuition fee payment.', 'read' => false, 'created_at' => '2025-04-03 15:30:00', 'updated_at' => '2025-04-03 15:30:00'],
            ['id' => 3, 'user_id' => 2, 'type' => 'exam', 'title' => 'Exam Schedule Updated', 'message' => 'Final exam schedule has been published.', 'read' => true, 'created_at' => '2025-04-02 12:00:00', 'updated_at' => '2025-04-02 12:00:00'],
            ['id' => 4, 'user_id' => 2, 'type' => 'assignment', 'title' => 'New Assignment Posted', 'message' => 'Algebra Homework 5 has been posted for Grade 10A.', 'read' => false, 'created_at' => '2025-04-01 09:00:00', 'updated_at' => '2025-04-01 09:00:00'],
            ['id' => 5, 'user_id' => 2, 'type' => 'general', 'title' => 'Welcome to EduNova', 'message' => 'Welcome to the new school management system.', 'read' => true, 'created_at' => '2025-03-15 00:00:00', 'updated_at' => '2025-03-15 00:00:00'],
        ]);
    }
}
