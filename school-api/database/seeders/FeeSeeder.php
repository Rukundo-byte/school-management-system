<?php

namespace Database\Seeders;

use App\Models\Fee;
use Illuminate\Database\Seeder;

class FeeSeeder extends Seeder
{
    public function run(): void
    {
        Fee::insert([
            ['id' => 1, 'name' => 'Tuition Fee - Term 1', 'school_id' => 1, 'class_id' => 1, 'amount' => 5000.00, 'due_date' => '2025-03-01', 'term' => 'Term 1', 'academic_year' => '2025', 'type' => 'tuition', 'description' => 'Tuition fee for Term 1', 'status' => 'active', 'created_at' => '2025-01-10 00:00:00', 'updated_at' => '2025-01-10 00:00:00'],
            ['id' => 2, 'name' => 'Tuition Fee - Term 2', 'school_id' => 1, 'class_id' => 1, 'amount' => 5000.00, 'due_date' => '2025-06-01', 'term' => 'Term 2', 'academic_year' => '2025', 'type' => 'tuition', 'description' => 'Tuition fee for Term 2', 'status' => 'active', 'created_at' => '2025-01-10 00:00:00', 'updated_at' => '2025-01-10 00:00:00'],
            ['id' => 3, 'name' => 'Library Fee', 'school_id' => 1, 'class_id' => 2, 'amount' => 500.00, 'due_date' => '2025-03-01', 'term' => 'Term 1', 'academic_year' => '2025', 'type' => 'library', 'description' => 'Annual library fee', 'status' => 'active', 'created_at' => '2025-01-10 00:00:00', 'updated_at' => '2025-01-10 00:00:00'],
        ]);
    }
}
