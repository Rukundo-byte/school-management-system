<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'class_id',
        'school_id',
        'gender',
        'date_of_birth',
        'address',
        'profile_image',
        'status',
        'guardian_name',
        'guardian_phone',
        'enrollment_date',
    ];

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function class()
    {
        return $this->belongsTo(ClassModel::class, 'class_id');
    }

    public function attendance()
    {
        return $this->hasMany(Attendance::class);
    }

    public function grades()
    {
        return $this->hasMany(Grade::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function parents()
    {
        return $this->belongsToMany(Parent_::class, 'parent_student', 'student_id', 'parent_id');
    }
}
