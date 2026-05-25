<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ExamResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'type' => $this->type,
            'subjectId' => $this->subject_id,
            'classId' => $this->class_id,
            'schoolId' => $this->school_id,
            'subjectName' => $this->whenLoaded('subject', fn() => $this->subject?->name),
            'className' => $this->whenLoaded('class', fn() => $this->class?->name),
            'date' => $this->date,
            'startTime' => $this->start_time,
            'endTime' => $this->end_time,
            'totalMarks' => $this->total_marks,
            'passingMarks' => $this->passing_marks,
            'status' => $this->status,
            'createdAt' => $this->created_at,
        ];
    }
}
