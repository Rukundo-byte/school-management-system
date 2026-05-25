<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\StudentResource;
use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Student::with('class');
        if ($request->search) {
            $q = $request->search;
            $query->where(function ($w) use ($q) {
                $w->where('first_name', 'like', "%{$q}%")
                  ->orWhere('last_name', 'like', "%{$q}%")
                  ->orWhere('email', 'like', "%{$q}%");
            });
        }
        if ($request->class) {
            $query->where('class_id', $request->class);
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }
        $students = $query->paginate($request->perPage ?? 20);
        return response()->json([
            'data' => StudentResource::collection($students->items()),
            'total' => $students->total(),
            'page' => $students->currentPage(),
            'perPage' => $students->perPage(),
            'totalPages' => $students->lastPage(),
            'status' => 200,
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $student = Student::with('class', 'school', 'parents')->findOrFail($id);
        return response()->json(['data' => new StudentResource($student), 'status' => 200]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'firstName' => 'required|string',
            'lastName' => 'required|string',
            'email' => 'nullable|email|unique:students,email',
            'phone' => 'nullable|string',
            'classId' => 'nullable|exists:classes,id',
            'schoolId' => 'required|exists:schools,id',
            'gender' => 'nullable|string',
            'dateOfBirth' => 'nullable|date',
            'address' => 'nullable|string',
            'profileImage' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'status' => 'sometimes|string',
            'guardianName' => 'nullable|string',
            'guardianPhone' => 'nullable|string',
            'enrollmentDate' => 'nullable|date',
        ]);
        $student = Student::create([
            'first_name' => $data['firstName'],
            'last_name' => $data['lastName'],
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'class_id' => $data['classId'] ?? null,
            'school_id' => $data['schoolId'],
            'gender' => $data['gender'] ?? null,
            'date_of_birth' => $data['dateOfBirth'] ?? null,
            'address' => $data['address'] ?? null,
            'profile_image' => $request->hasFile('profileImage') ? $request->file('profileImage')->store('students', 'public') : null,
            'status' => $data['status'] ?? 'active',
            'guardian_name' => $data['guardianName'] ?? null,
            'guardian_phone' => $data['guardianPhone'] ?? null,
            'enrollment_date' => $data['enrollmentDate'] ?? null,
        ]);
        return response()->json(['data' => new StudentResource($student), 'status' => 200, 'message' => 'Success']);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $student = Student::findOrFail($id);
        $data = $request->validate([
            'firstName' => 'sometimes|string',
            'lastName' => 'sometimes|string',
            'email' => 'nullable|email|unique:students,email,' . $id,
            'phone' => 'nullable|string',
            'classId' => 'nullable|exists:classes,id',
            'gender' => 'nullable|string',
            'dateOfBirth' => 'nullable|date',
            'address' => 'nullable|string',
            'profileImage' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'status' => 'sometimes|string',
            'guardianName' => 'nullable|string',
            'guardianPhone' => 'nullable|string',
            'enrollmentDate' => 'nullable|date',
        ]);
        $student->update([
            'first_name' => $data['firstName'] ?? $student->first_name,
            'last_name' => $data['lastName'] ?? $student->last_name,
            'email' => array_key_exists('email', $data) ? $data['email'] : $student->email,
            'phone' => array_key_exists('phone', $data) ? $data['phone'] : $student->phone,
            'class_id' => array_key_exists('classId', $data) ? $data['classId'] : $student->class_id,
            'gender' => array_key_exists('gender', $data) ? $data['gender'] : $student->gender,
            'date_of_birth' => array_key_exists('dateOfBirth', $data) ? $data['dateOfBirth'] : $student->date_of_birth,
            'address' => array_key_exists('address', $data) ? $data['address'] : $student->address,
            'profile_image' => $request->hasFile('profileImage')
                ? tap($request->file('profileImage')->store('students', 'public'), function ($path) use ($student) {
                    if ($student->profile_image) {
                        Storage::disk('public')->delete($student->profile_image);
                    }
                  })
                : $student->profile_image,
            'status' => $data['status'] ?? $student->status,
            'guardian_name' => array_key_exists('guardianName', $data) ? $data['guardianName'] : $student->guardian_name,
            'guardian_phone' => array_key_exists('guardianPhone', $data) ? $data['guardianPhone'] : $student->guardian_phone,
            'enrollment_date' => array_key_exists('enrollmentDate', $data) ? $data['enrollmentDate'] : $student->enrollment_date,
        ]);
        return response()->json(['data' => new StudentResource($student->fresh()), 'status' => 200]);
    }

    public function destroy(int $id): JsonResponse
    {
        $student = Student::findOrFail($id);
        if ($student->profile_image) {
            Storage::disk('public')->delete($student->profile_image);
        }
        $student->delete();
        return response()->json(['data' => ['id' => $id], 'status' => 200]);
    }
}
