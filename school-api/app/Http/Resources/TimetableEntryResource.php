<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TimetableEntryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'classId' => $this->class_id,
            'subjectId' => $this->subject_id,
            'teacherId' => $this->teacher_id,
            'dayOfWeek' => $this->day_of_week,
            'startTime' => $this->start_time,
            'endTime' => $this->end_time,
            'room' => $this->room,
            'className' => $this->whenLoaded('class', fn() => $this->class?->name),
            'subjectName' => $this->whenLoaded('subject', fn() => $this->subject?->name),
            'teacherName' => $this->whenLoaded('teacher', fn() => $this->teacher?->first_name . ' ' . $this->teacher?->last_name),
            'createdAt' => $this->created_at,
        ];
    }
}
