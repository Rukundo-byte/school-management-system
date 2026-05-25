<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SubjectResource;
use App\Models\Subject;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Subject::query();
        if ($request->search) {
            $q = $request->search;
            $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                  ->orWhere('code', 'like', "%{$q}%");
            });
        }
        if ($request->classId) {
            $query->where('class_id', $request->classId);
        }
        if ($request->teacherId) {
            $query->where('teacher_id', $request->teacherId);
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }
        $subjects = $query->paginate($request->perPage ?? 20);
        return response()->json([
            'data' => SubjectResource::collection($subjects->items()),
            'total' => $subjects->total(),
            'page' => $subjects->currentPage(),
            'perPage' => $subjects->perPage(),
            'totalPages' => $subjects->lastPage(),
            'status' => 200,
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $subject = Subject::findOrFail($id);
        return response()->json(['data' => new SubjectResource($subject), 'status' => 200]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => 'required|string',
            'code' => 'required|string',
            'schoolId' => 'required|exists:schools,id',
            'teacherId' => 'nullable|exists:users,id',
            'classId' => 'nullable|exists:classes,id',
            'credits' => 'nullable|integer',
            'status' => 'sometimes|string',
        ]);
        $subject = Subject::create([
            'name' => $data['name'],
            'code' => $data['code'],
            'school_id' => $data['schoolId'],
            'teacher_id' => $data['teacherId'] ?? null,
            'class_id' => $data['classId'] ?? null,
            'credits' => $data['credits'] ?? 0,
            'status' => $data['status'] ?? 'active',
        ]);
        return response()->json(['data' => new SubjectResource($subject), 'status' => 200, 'message' => 'Success']);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $subject = Subject::findOrFail($id);
        $data = $request->validate([
            'name' => 'sometimes|string',
            'code' => 'sometimes|string',
            'teacherId' => 'nullable|exists:users,id',
            'classId' => 'nullable|exists:classes,id',
            'credits' => 'nullable|integer',
            'status' => 'sometimes|string',
        ]);
        $subject->update([
            'name' => $data['name'] ?? $subject->name,
            'code' => $data['code'] ?? $subject->code,
            'teacher_id' => array_key_exists('teacherId', $data) ? $data['teacherId'] : $subject->teacher_id,
            'class_id' => array_key_exists('classId', $data) ? $data['classId'] : $subject->class_id,
            'credits' => $data['credits'] ?? $subject->credits,
            'status' => $data['status'] ?? $subject->status,
        ]);
        return response()->json(['data' => new SubjectResource($subject->fresh()), 'status' => 200]);
    }

    public function destroy(int $id): JsonResponse
    {
        Subject::findOrFail($id)->delete();
        return response()->json(['data' => ['id' => $id], 'status' => 200]);
    }
}
