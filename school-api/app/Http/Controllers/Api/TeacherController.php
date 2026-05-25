<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TeacherResource;
use App\Models\Teacher;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Teacher::with('subjects');
        if ($request->search) {
            $q = $request->search;
            $query->where(function ($w) use ($q) {
                $w->where('first_name', 'like', "%{$q}%")
                  ->orWhere('last_name', 'like', "%{$q}%")
                  ->orWhere('email', 'like', "%{$q}%");
            });
        }
        if ($request->specialization) {
            $query->where('specialization', 'like', "%{$request->specialization}%");
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }
        $teachers = $query->paginate($request->perPage ?? 20);
        return response()->json([
            'data' => TeacherResource::collection($teachers->items()),
            'total' => $teachers->total(),
            'page' => $teachers->currentPage(),
            'perPage' => $teachers->perPage(),
            'totalPages' => $teachers->lastPage(),
            'status' => 200,
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $teacher = Teacher::with('subjects', 'school')->findOrFail($id);
        return response()->json(['data' => new TeacherResource($teacher), 'status' => 200]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'firstName' => 'required|string',
            'lastName' => 'required|string',
            'email' => 'required|email|unique:teachers,email',
            'phone' => 'nullable|string',
            'schoolId' => 'required|exists:schools,id',
            'gender' => 'nullable|string',
            'dateOfBirth' => 'nullable|date',
            'address' => 'nullable|string',
            'qualification' => 'nullable|string',
            'specialization' => 'nullable|string',
            'status' => 'sometimes|string',
            'hireDate' => 'nullable|date',
            'subjectIds' => 'nullable|array',
            'subjectIds.*' => 'exists:subjects,id',
        ]);
        $teacher = Teacher::create([
            'first_name' => $data['firstName'],
            'last_name' => $data['lastName'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'school_id' => $data['schoolId'],
            'gender' => $data['gender'] ?? null,
            'date_of_birth' => $data['dateOfBirth'] ?? null,
            'address' => $data['address'] ?? null,
            'qualification' => $data['qualification'] ?? null,
            'specialization' => $data['specialization'] ?? null,
            'status' => $data['status'] ?? 'active',
            'hire_date' => $data['hireDate'] ?? null,
        ]);
        if (!empty($data['subjectIds'])) {
            $teacher->subjects()->sync($data['subjectIds']);
        }
        return response()->json(['data' => new TeacherResource($teacher->load('subjects')), 'status' => 200, 'message' => 'Success']);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $teacher = Teacher::findOrFail($id);
        $data = $request->validate([
            'firstName' => 'sometimes|string',
            'lastName' => 'sometimes|string',
            'email' => 'sometimes|email|unique:teachers,email,' . $id,
            'phone' => 'nullable|string',
            'gender' => 'nullable|string',
            'dateOfBirth' => 'nullable|date',
            'address' => 'nullable|string',
            'qualification' => 'nullable|string',
            'specialization' => 'nullable|string',
            'status' => 'sometimes|string',
            'hireDate' => 'nullable|date',
            'subjectIds' => 'nullable|array',
            'subjectIds.*' => 'exists:subjects,id',
        ]);
        $teacher->update([
            'first_name' => $data['firstName'] ?? $teacher->first_name,
            'last_name' => $data['lastName'] ?? $teacher->last_name,
            'email' => $data['email'] ?? $teacher->email,
            'phone' => array_key_exists('phone', $data) ? $data['phone'] : $teacher->phone,
            'gender' => array_key_exists('gender', $data) ? $data['gender'] : $teacher->gender,
            'date_of_birth' => array_key_exists('dateOfBirth', $data) ? $data['dateOfBirth'] : $teacher->date_of_birth,
            'address' => array_key_exists('address', $data) ? $data['address'] : $teacher->address,
            'qualification' => array_key_exists('qualification', $data) ? $data['qualification'] : $teacher->qualification,
            'specialization' => array_key_exists('specialization', $data) ? $data['specialization'] : $teacher->specialization,
            'status' => $data['status'] ?? $teacher->status,
            'hire_date' => array_key_exists('hireDate', $data) ? $data['hireDate'] : $teacher->hire_date,
        ]);
        if (array_key_exists('subjectIds', $data)) {
            $teacher->subjects()->sync($data['subjectIds'] ?? []);
        }
        return response()->json(['data' => new TeacherResource($teacher->fresh()->load('subjects')), 'status' => 200]);
    }

    public function destroy(int $id): JsonResponse
    {
        Teacher::findOrFail($id)->delete();
        return response()->json(['data' => ['id' => $id], 'status' => 200]);
    }
}
