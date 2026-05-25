<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TeacherResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'firstName' => $this->first_name,
            'lastName' => $this->last_name,
            'email' => $this->email,
            'phone' => $this->phone,
            'schoolId' => $this->school_id,
            'gender' => $this->gender,
            'dateOfBirth' => $this->date_of_birth,
            'address' => $this->address,
            'qualification' => $this->qualification,
            'specialization' => $this->specialization,
            'subjectIds' => $this->subjects->pluck('id'),
            'status' => $this->status,
            'hireDate' => $this->hire_date,
            'createdAt' => $this->created_at,
        ];
    }
}
