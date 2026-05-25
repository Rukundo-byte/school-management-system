<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AssignmentResource;
use App\Models\Assignment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Assignment::with('subject', 'class', 'teacher');
        if ($request->search) {
            $q = $request->search;
            $query->where('title', 'like', "%{$q}%");
        }
        if ($request->subjectId) {
            $query->where('subject_id', $request->subjectId);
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
        $assignments = $query->paginate($request->perPage ?? 20);
        return response()->json([
            'data' => AssignmentResource::collection($assignments->items()),
            'total' => $assignments->total(),
            'page' => $assignments->currentPage(),
            'perPage' => $assignments->perPage(),
            'totalPages' => $assignments->lastPage(),
            'status' => 200,
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $assignment = Assignment::with('subject', 'class', 'teacher')->findOrFail($id);
        return response()->json(['data' => new AssignmentResource($assignment), 'status' => 200]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string',
            'subjectId' => 'required|exists:subjects,id',
            'classId' => 'required|exists:classes,id',
            'teacherId' => 'required|exists:users,id',
            'dueDate' => 'nullable|date',
            'totalMarks' => 'nullable|integer',
            'status' => 'sometimes|string',
        ]);
        $assignment = Assignment::create([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'subject_id' => $data['subjectId'],
            'class_id' => $data['classId'],
            'teacher_id' => $data['teacherId'],
            'due_date' => $data['dueDate'] ?? null,
            'total_marks' => $data['totalMarks'] ?? 100,
            'status' => $data['status'] ?? 'active',
        ]);
        return response()->json(['data' => new AssignmentResource($assignment), 'status' => 200, 'message' => 'Success']);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $assignment = Assignment::findOrFail($id);
        $data = $request->validate([
            'title' => 'sometimes|string',
            'description' => 'nullable|string',
            'dueDate' => 'nullable|date',
            'totalMarks' => 'nullable|integer',
            'status' => 'sometimes|string',
        ]);
        $assignment->update([
            'title' => $data['title'] ?? $assignment->title,
            'description' => array_key_exists('description', $data) ? $data['description'] : $assignment->description,
            'due_date' => array_key_exists('dueDate', $data) ? $data['dueDate'] : $assignment->due_date,
            'total_marks' => $data['totalMarks'] ?? $assignment->total_marks,
            'status' => $data['status'] ?? $assignment->status,
        ]);
        return response()->json(['data' => new AssignmentResource($assignment->fresh()), 'status' => 200]);
    }

    public function destroy(int $id): JsonResponse
    {
        Assignment::findOrFail($id)->delete();
        return response()->json(['data' => ['id' => $id], 'status' => 200]);
    }
}
