<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubjectTeacherSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('subject_teacher')->insert([
            ['teacher_id' => 1, 'subject_id' => 1],
            ['teacher_id' => 1, 'subject_id' => 2],
            ['teacher_id' => 2, 'subject_id' => 3],
            ['teacher_id' => 2, 'subject_id' => 4],
            ['teacher_id' => 3, 'subject_id' => 5],
            ['teacher_id' => 4, 'subject_id' => 6],
        ]);
    }
}
