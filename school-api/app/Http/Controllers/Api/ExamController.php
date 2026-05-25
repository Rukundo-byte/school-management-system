<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ExamResource;
use App\Models\Exam;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Exam::with('subject', 'class');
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
        if ($request->type) {
            $query->where('type', $request->type);
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }
        $exams = $query->paginate($request->perPage ?? 20);
        return response()->json([
            'data' => ExamResource::collection($exams->items()),
            'total' => $exams->total(),
            'page' => $exams->currentPage(),
            'perPage' => $exams->perPage(),
            'totalPages' => $exams->lastPage(),
            'status' => 200,
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $exam = Exam::with('subject', 'class')->findOrFail($id);
        return response()->json(['data' => new ExamResource($exam), 'status' => 200]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'title' => 'required|string',
            'type' => 'required|string',
            'subjectId' => 'required|exists:subjects,id',
            'classId' => 'required|exists:classes,id',
            'schoolId' => 'required|exists:schools,id',
            'date' => 'required|date',
            'startTime' => 'nullable|string',
            'endTime' => 'nullable|string',
            'totalMarks' => 'nullable|integer',
            'passingMarks' => 'nullable|integer',
            'status' => 'sometimes|string',
        ]);
        $exam = Exam::create([
            'title' => $data['title'],
            'type' => $data['type'],
            'subject_id' => $data['subjectId'],
            'class_id' => $data['classId'],
            'school_id' => $data['schoolId'],
            'date' => $data['date'],
            'start_time' => $data['startTime'] ?? null,
            'end_time' => $data['endTime'] ?? null,
            'total_marks' => $data['totalMarks'] ?? 100,
            'passing_marks' => $data['passingMarks'] ?? 40,
            'status' => $data['status'] ?? 'upcoming',
        ]);
        return response()->json(['data' => new ExamResource($exam), 'status' => 200, 'message' => 'Success']);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $exam = Exam::findOrFail($id);
        $data = $request->validate([
            'title' => 'sometimes|string',
            'type' => 'sometimes|string',
            'subjectId' => 'sometimes|exists:subjects,id',
            'classId' => 'sometimes|exists:classes,id',
            'date' => 'sometimes|date',
            'startTime' => 'nullable|string',
            'endTime' => 'nullable|string',
            'totalMarks' => 'nullable|integer',
            'passingMarks' => 'nullable|integer',
            'status' => 'sometimes|string',
        ]);
        $exam->update([
            'title' => $data['title'] ?? $exam->title,
            'type' => $data['type'] ?? $exam->type,
            'subject_id' => $data['subjectId'] ?? $exam->subject_id,
            'class_id' => $data['classId'] ?? $exam->class_id,
            'date' => $data['date'] ?? $exam->date,
            'start_time' => array_key_exists('startTime', $data) ? $data['startTime'] : $exam->start_time,
            'end_time' => array_key_exists('endTime', $data) ? $data['endTime'] : $exam->end_time,
            'total_marks' => $data['totalMarks'] ?? $exam->total_marks,
            'passing_marks' => $data['passingMarks'] ?? $exam->passing_marks,
            'status' => $data['status'] ?? $exam->status,
        ]);
        return response()->json(['data' => new ExamResource($exam->fresh()), 'status' => 200]);
    }

    public function destroy(int $id): JsonResponse
    {
        Exam::findOrFail($id)->delete();
        return response()->json(['data' => ['id' => $id], 'status' => 200]);
    }
}
