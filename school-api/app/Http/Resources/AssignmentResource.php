<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AssignmentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'subjectId' => $this->subject_id,
            'classId' => $this->class_id,
            'teacherId' => $this->teacher_id,
            'dueDate' => $this->due_date,
            'totalMarks' => $this->total_marks,
            'status' => $this->status,
            'createdAt' => $this->created_at,
        ];
    }
}
