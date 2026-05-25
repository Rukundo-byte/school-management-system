<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class StudentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'firstName' => $this->first_name,
            'lastName' => $this->last_name,
            'email' => $this->email,
            'phone' => $this->phone,
            'classId' => $this->class_id,
            'className' => $this->class?->name,
            'schoolId' => $this->school_id,
            'gender' => $this->gender,
            'dateOfBirth' => $this->date_of_birth,
            'address' => $this->address,
            'profileImage' => $this->profile_image ? Storage::disk('public')->url($this->profile_image) : null,
            'status' => $this->status,
            'guardianName' => $this->guardian_name,
            'guardianPhone' => $this->guardian_phone,
            'enrollmentDate' => $this->enrollment_date,
            'createdAt' => $this->created_at,
        ];
    }
}
