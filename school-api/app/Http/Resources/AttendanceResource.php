<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AttendanceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'studentId' => $this->student_id,
            'studentName' => $this->student ? $this->student->first_name . ' ' . $this->student->last_name : null,
            'classId' => $this->class_id,
            'subjectId' => $this->subject_id,
            'date' => $this->date,
            'status' => $this->status,
            'remarks' => $this->remarks,
            'createdAt' => $this->created_at,
        ];
    }
}
