<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FeeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'schoolId' => $this->school_id,
            'classId' => $this->class_id,
            'amount' => (float) $this->amount,
            'dueDate' => $this->due_date,
            'term' => $this->term,
            'academicYear' => $this->academic_year,
            'type' => $this->type,
            'description' => $this->description,
            'status' => $this->status,
            'createdAt' => $this->created_at,
        ];
    }
}
