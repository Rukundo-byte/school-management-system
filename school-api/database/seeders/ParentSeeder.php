<?php

namespace Database\Seeders;

use App\Models\Parent_;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ParentSeeder extends Seeder
{
    public function run(): void
    {
        Parent_::insert([
            ['id' => 1, 'first_name' => 'Mark', 'last_name' => 'Johnson', 'email' => 'mark.johnson@example.com', 'phone' => '+1234567899', 'occupation' => 'Engineer', 'address' => '123 Main St', 'status' => 'active', 'created_at' => '2025-01-15 00:00:00', 'updated_at' => '2025-01-15 00:00:00'],
            ['id' => 2, 'first_name' => 'Sarah', 'last_name' => 'Williams', 'email' => 'sarah.williams@example.com', 'phone' => '+1234567898', 'occupation' => 'Doctor', 'address' => '456 Oak Ave', 'status' => 'active', 'created_at' => '2025-01-16 00:00:00', 'updated_at' => '2025-01-16 00:00:00'],
            ['id' => 3, 'first_name' => 'Lucy', 'last_name' => 'Brown', 'email' => 'lucy.brown@example.com', 'phone' => '+1234567897', 'occupation' => 'Teacher', 'address' => '789 Pine Rd', 'status' => 'active', 'created_at' => '2025-01-17 00:00:00', 'updated_at' => '2025-01-17 00:00:00'],
            ['id' => 4, 'first_name' => 'Hippolyta', 'last_name' => 'Prince', 'email' => 'hippolyta.prince@example.com', 'phone' => '+1234567896', 'occupation' => 'Lawyer', 'address' => '321 Elm St', 'status' => 'active', 'created_at' => '2025-01-18 00:00:00', 'updated_at' => '2025-01-18 00:00:00'],
            ['id' => 5, 'first_name' => 'Julia', 'last_name' => 'Hunt', 'email' => 'julia.hunt@example.com', 'phone' => '+1234567895', 'occupation' => 'Architect', 'address' => '654 Maple Dr', 'status' => 'active', 'created_at' => '2025-01-19 00:00:00', 'updated_at' => '2025-01-19 00:00:00'],
            ['id' => 6, 'first_name' => 'Jack', 'last_name' => 'Smith', 'email' => 'jack.smith@example.com', 'phone' => '+1234567890', 'occupation' => 'Business Owner', 'address' => '987 Cedar Ln', 'status' => 'inactive', 'created_at' => '2025-01-20 00:00:00', 'updated_at' => '2025-01-20 00:00:00'],
        ]);

        DB::table('parent_student')->insert([
            ['parent_id' => 1, 'student_id' => 1],
            ['parent_id' => 2, 'student_id' => 2],
            ['parent_id' => 3, 'student_id' => 3],
            ['parent_id' => 4, 'student_id' => 4],
            ['parent_id' => 5, 'student_id' => 5],
        ]);
    }
}
