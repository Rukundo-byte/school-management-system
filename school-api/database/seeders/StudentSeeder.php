<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        Student::insert([
            ['id' => 1, 'first_name' => 'Alice', 'last_name' => 'Johnson', 'email' => 'alice@example.com', 'phone' => '+1234567890', 'class_id' => 1, 'school_id' => 1, 'gender' => 'female', 'date_of_birth' => '2010-05-15', 'address' => '123 Main St', 'status' => 'active', 'guardian_name' => 'Mark Johnson', 'guardian_phone' => '+1234567899', 'enrollment_date' => '2025-09-01', 'created_at' => '2025-01-15 00:00:00', 'updated_at' => '2025-01-15 00:00:00'],
            ['id' => 2, 'first_name' => 'Bob', 'last_name' => 'Williams', 'email' => 'bob@example.com', 'phone' => '+1234567891', 'class_id' => 1, 'school_id' => 1, 'gender' => 'male', 'date_of_birth' => '2011-03-20', 'address' => '456 Oak Ave', 'status' => 'active', 'guardian_name' => 'Sarah Williams', 'guardian_phone' => '+1234567898', 'enrollment_date' => '2025-09-01', 'created_at' => '2025-01-16 00:00:00', 'updated_at' => '2025-01-16 00:00:00'],
            ['id' => 3, 'first_name' => 'Charlie', 'last_name' => 'Brown', 'email' => 'charlie@example.com', 'phone' => '+1234567892', 'class_id' => 2, 'school_id' => 1, 'gender' => 'male', 'date_of_birth' => '2010-11-08', 'address' => '789 Pine Rd', 'status' => 'active', 'guardian_name' => 'Lucy Brown', 'guardian_phone' => '+1234567897', 'enrollment_date' => '2025-09-01', 'created_at' => '2025-01-17 00:00:00', 'updated_at' => '2025-01-17 00:00:00'],
            ['id' => 4, 'first_name' => 'Diana', 'last_name' => 'Prince', 'email' => 'diana@example.com', 'phone' => '+1234567893', 'class_id' => 2, 'school_id' => 1, 'gender' => 'female', 'date_of_birth' => '2011-07-22', 'address' => '321 Elm St', 'status' => 'active', 'guardian_name' => 'Hippolyta Prince', 'guardian_phone' => '+1234567896', 'enrollment_date' => '2025-09-01', 'created_at' => '2025-01-18 00:00:00', 'updated_at' => '2025-01-18 00:00:00'],
            ['id' => 5, 'first_name' => 'Ethan', 'last_name' => 'Hunt', 'email' => 'ethan@example.com', 'phone' => '+1234567894', 'class_id' => 3, 'school_id' => 1, 'gender' => 'male', 'date_of_birth' => '2009-02-14', 'address' => '654 Maple Dr', 'status' => 'inactive', 'guardian_name' => 'Julia Hunt', 'guardian_phone' => '+1234567895', 'enrollment_date' => '2025-09-01', 'created_at' => '2025-01-19 00:00:00', 'updated_at' => '2025-01-19 00:00:00'],
        ]);
    }
}
