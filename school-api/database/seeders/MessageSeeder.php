<?php

namespace Database\Seeders;

use App\Models\Message;
use Illuminate\Database\Seeder;

class MessageSeeder extends Seeder
{
    public function run(): void
    {
        Message::insert([
            ['id' => 1, 'from_user_id' => 3, 'to_user_id' => 2, 'subject' => 'Class schedule change', 'body' => "Hi, I'd like to request a change to the Grade 10A schedule.", 'read' => true, 'created_at' => '2025-04-01 09:00:00', 'updated_at' => '2025-04-01 09:00:00'],
            ['id' => 2, 'from_user_id' => 2, 'to_user_id' => 3, 'subject' => 'Re: Class schedule change', 'body' => "Sure, let's discuss during break time.", 'read' => true, 'created_at' => '2025-04-01 10:30:00', 'updated_at' => '2025-04-01 10:30:00'],
            ['id' => 3, 'from_user_id' => 1, 'to_user_id' => 2, 'subject' => 'Budget approval', 'body' => 'Please submit the annual budget for the school by Friday.', 'read' => false, 'created_at' => '2025-04-03 08:00:00', 'updated_at' => '2025-04-03 08:00:00'],
            ['id' => 4, 'from_user_id' => 3, 'to_user_id' => 2, 'subject' => 'Student performance report', 'body' => 'The midterm results are ready for review.', 'read' => false, 'created_at' => '2025-04-04 14:00:00', 'updated_at' => '2025-04-04 14:00:00'],
        ]);
    }
}
