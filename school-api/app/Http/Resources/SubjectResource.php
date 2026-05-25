<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SubjectResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'code' => $this->code,
            'schoolId' => $this->school_id,
            'teacherId' => $this->teacher_id,
            'classId' => $this->class_id,
            'credits' => $this->credits,
            'status' => $this->status,
            'createdAt' => $this->created_at,
        ];
    }
}
