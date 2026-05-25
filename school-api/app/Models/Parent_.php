<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Parent_ extends Model
{
    protected $table = 'parents';

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'occupation',
        'address',
        'status',
    ];

    public function students()
    {
        return $this->belongsToMany(Student::class, 'parent_student', 'parent_id', 'student_id');
    }
}
