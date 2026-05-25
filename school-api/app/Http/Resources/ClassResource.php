<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClassResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'grade' => $this->grade,
            'section' => $this->section,
            'schoolId' => $this->school_id,
            'teacherId' => $this->teacher_id,
            'teacherName' => $this->teacher ? $this->teacher->first_name . ' ' . $this->teacher->last_name : null,
            'room' => $this->room,
            'capacity' => $this->capacity,
            'studentCount' => $this->student_count,
            'status' => $this->status,
            'createdAt' => $this->created_at,
        ];
    }
}
