<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ClassResource;
use App\Models\ClassModel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = ClassModel::with('teacher');
        if ($request->search) {
            $q = $request->search;
            $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                  ->orWhere('grade', 'like', "%{$q}%")
                  ->orWhere('section', 'like', "%{$q}%");
            });
        }
        if ($request->grade) {
            $query->where('grade', $request->grade);
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }
        $classes = $query->paginate($request->perPage ?? 20);
        return response()->json([
            'data' => ClassResource::collection($classes->items()),
            'total' => $classes->total(),
            'page' => $classes->currentPage(),
            'perPage' => $classes->perPage(),
            'totalPages' => $classes->lastPage(),
            'status' => 200,
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $class = ClassModel::with('teacher', 'students', 'subjects')->findOrFail($id);
        return response()->json(['data' => new ClassResource($class), 'status' => 200]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => 'required|string',
            'grade' => 'required|integer',
            'section' => 'required|string',
            'schoolId' => 'required|exists:schools,id',
            'teacherId' => 'nullable|exists:users,id',
            'room' => 'nullable|string',
            'capacity' => 'nullable|integer',
            'status' => 'sometimes|string',
        ]);
        $class = ClassModel::create([
            'name' => $data['name'],
            'grade' => $data['grade'],
            'section' => $data['section'],
            'school_id' => $data['schoolId'],
            'teacher_id' => $data['teacherId'] ?? null,
            'room' => $data['room'] ?? null,
            'capacity' => $data['capacity'] ?? 30,
            'status' => $data['status'] ?? 'active',
        ]);
        return response()->json(['data' => new ClassResource($class), 'status' => 200, 'message' => 'Success']);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $class = ClassModel::findOrFail($id);
        $data = $request->validate([
            'name' => 'sometimes|string',
            'grade' => 'sometimes|integer',
            'section' => 'sometimes|string',
            'teacherId' => 'nullable|exists:users,id',
            'room' => 'nullable|string',
            'capacity' => 'nullable|integer',
            'status' => 'sometimes|string',
        ]);
        $class->update([
            'name' => $data['name'] ?? $class->name,
            'grade' => $data['grade'] ?? $class->grade,
            'section' => $data['section'] ?? $class->section,
            'teacher_id' => array_key_exists('teacherId', $data) ? $data['teacherId'] : $class->teacher_id,
            'room' => array_key_exists('room', $data) ? $data['room'] : $class->room,
            'capacity' => $data['capacity'] ?? $class->capacity,
            'status' => $data['status'] ?? $class->status,
        ]);
        return response()->json(['data' => new ClassResource($class->fresh()), 'status' => 200]);
    }

    public function destroy(int $id): JsonResponse
    {
        ClassModel::findOrFail($id)->delete();
        return response()->json(['data' => ['id' => $id], 'status' => 200]);
    }
}
