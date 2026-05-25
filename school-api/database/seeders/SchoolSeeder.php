<?php

namespace Database\Seeders;

use App\Models\School;
use Illuminate\Database\Seeder;

class SchoolSeeder extends Seeder
{
    public function run(): void
    {
        School::insert([
            [
                'id' => 1,
                'name' => 'Springfield International School',
                'email' => 'info@springfield.edu',
                'phone' => '+1234567890',
                'address' => '123 Education Ave',
                'status' => 'active',
                'created_at' => '2025-01-01 00:00:00',
                'updated_at' => '2025-01-01 00:00:00',
            ],
            [
                'id' => 2,
                'name' => 'Oakridge Academy',
                'email' => 'info@oakridge.edu',
                'phone' => '+1234567891',
                'address' => '456 Learning Blvd',
                'status' => 'active',
                'created_at' => '2025-01-15 00:00:00',
                'updated_at' => '2025-01-15 00:00:00',
            ],
            [
                'id' => 3,
                'name' => 'Riverside High School',
                'email' => 'info@riverside.edu',
                'phone' => '+1234567892',
                'address' => '789 River Rd',
                'status' => 'active',
                'created_at' => '2025-02-01 00:00:00',
                'updated_at' => '2025-02-01 00:00:00',
            ],
            [
                'id' => 4,
                'name' => "St. Mary's Academy",
                'email' => 'info@stmary.edu',
                'phone' => '+1234567893',
                'address' => '321 Church St',
                'status' => 'active',
                'created_at' => '2025-02-15 00:00:00',
                'updated_at' => '2025-02-15 00:00:00',
            ],
            [
                'id' => 5,
                'name' => 'Westfield Preparatory',
                'email' => 'info@westfield.edu',
                'phone' => '+1234567894',
                'address' => '654 Prep Way',
                'status' => 'active',
                'created_at' => '2025-03-01 00:00:00',
                'updated_at' => '2025-03-01 00:00:00',
            ],
        ]);
    }
}
