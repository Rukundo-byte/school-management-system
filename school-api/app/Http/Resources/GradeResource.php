<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GradeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'studentId' => $this->student_id,
            'subjectId' => $this->subject_id,
            'examId' => $this->exam_id,
            'classId' => $this->class_id,
            'studentName' => $this->whenLoaded('student', fn() => $this->student?->first_name . ' ' . $this->student?->last_name),
            'subjectName' => $this->whenLoaded('subject', fn() => $this->subject?->name),
            'className' => $this->whenLoaded('class', fn() => $this->class?->name),
            'score' => $this->score,
            'totalMarks' => $this->total_marks,
            'grade' => $this->grade,
            'remarks' => $this->remarks,
            'createdAt' => $this->created_at,
        ];
    }
}
