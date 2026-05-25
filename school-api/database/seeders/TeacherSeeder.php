<?php

namespace Database\Seeders;

use App\Models\Teacher;
use Illuminate\Database\Seeder;

class TeacherSeeder extends Seeder
{
    public function run(): void
    {
        Teacher::insert([
            ['id' => 1, 'first_name' => 'Sarah', 'last_name' => 'Johnson', 'email' => 'sarah.johnson@school.com', 'phone' => '+1234567892', 'school_id' => 1, 'gender' => 'female', 'date_of_birth' => '1985-04-12', 'address' => '456 Oak Ave', 'qualification' => 'M.Ed', 'specialization' => 'Mathematics', 'status' => 'active', 'hire_date' => '2020-08-15', 'created_at' => '2025-01-03 00:00:00', 'updated_at' => '2025-01-03 00:00:00'],
            ['id' => 2, 'first_name' => 'Michael', 'last_name' => 'Davis', 'email' => 'michael.davis@school.com', 'phone' => '+1234567893', 'school_id' => 1, 'gender' => 'male', 'date_of_birth' => '1982-09-05', 'address' => '789 Pine Rd', 'qualification' => 'B.Sc', 'specialization' => 'Science', 'status' => 'active', 'hire_date' => '2019-11-01', 'created_at' => '2025-01-04 00:00:00', 'updated_at' => '2025-01-04 00:00:00'],
            ['id' => 3, 'first_name' => 'Emily', 'last_name' => 'Wilson', 'email' => 'emily.wilson@school.com', 'phone' => '+1234567894', 'school_id' => 1, 'gender' => 'female', 'date_of_birth' => '1988-12-20', 'address' => '321 Elm St', 'qualification' => 'M.A.', 'specialization' => 'English', 'status' => 'active', 'hire_date' => '2021-01-10', 'created_at' => '2025-01-05 00:00:00', 'updated_at' => '2025-01-05 00:00:00'],
            ['id' => 4, 'first_name' => 'James', 'last_name' => 'Brown', 'email' => 'james.brown@school.com', 'phone' => '+1234567895', 'school_id' => 1, 'gender' => 'male', 'date_of_birth' => '1979-06-15', 'address' => '654 Maple Dr', 'qualification' => 'Ph.D.', 'specialization' => 'History', 'status' => 'inactive', 'hire_date' => '2018-04-20', 'created_at' => '2025-01-06 00:00:00', 'updated_at' => '2025-01-06 00:00:00'],
        ]);
    }
}
