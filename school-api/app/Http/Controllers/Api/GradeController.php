<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\GradeResource;
use App\Models\Grade;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Grade::with('student', 'subject', 'exam', 'class');
        if ($request->studentId) {
            $query->where('student_id', $request->studentId);
        }
        if ($request->subjectId) {
            $query->where('subject_id', $request->subjectId);
        }
        if ($request->examId) {
            $query->where('exam_id', $request->examId);
        }
        if ($request->classId) {
            $query->where('class_id', $request->classId);
        }
        $grades = $query->paginate($request->perPage ?? 20);
        return response()->json([
            'data' => GradeResource::collection($grades->items()),
            'total' => $grades->total(),
            'page' => $grades->currentPage(),
            'perPage' => $grades->perPage(),
            'totalPages' => $grades->lastPage(),
            'status' => 200,
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $grade = Grade::with('student', 'subject', 'exam')->findOrFail($id);
        return response()->json(['data' => new GradeResource($grade), 'status' => 200]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'studentId' => 'required|exists:students,id',
            'subjectId' => 'required|exists:subjects,id',
            'examId' => 'required|exists:exams,id',
            'classId' => 'required|exists:classes,id',
            'score' => 'required|numeric',
            'totalMarks' => 'nullable|integer',
            'grade' => 'nullable|string',
            'remarks' => 'nullable|string',
        ]);
        $grade = Grade::create([
            'student_id' => $data['studentId'],
            'subject_id' => $data['subjectId'],
            'exam_id' => $data['examId'],
            'class_id' => $data['classId'],
            'score' => $data['score'],
            'total_marks' => $data['totalMarks'] ?? 100,
            'grade' => $data['grade'] ?? null,
            'remarks' => $data['remarks'] ?? null,
        ]);
        return response()->json(['data' => new GradeResource($grade), 'status' => 200, 'message' => 'Success']);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $grade = Grade::findOrFail($id);
        $data = $request->validate([
            'score' => 'sometimes|numeric',
            'totalMarks' => 'nullable|integer',
            'grade' => 'nullable|string',
            'remarks' => 'nullable|string',
        ]);
        $grade->update([
            'score' => $data['score'] ?? $grade->score,
            'total_marks' => $data['totalMarks'] ?? $grade->total_marks,
            'grade' => array_key_exists('grade', $data) ? $data['grade'] : $grade->grade,
            'remarks' => array_key_exists('remarks', $data) ? $data['remarks'] : $grade->remarks,
        ]);
        return response()->json(['data' => new GradeResource($grade->fresh()), 'status' => 200]);
    }

    public function destroy(int $id): JsonResponse
    {
        Grade::findOrFail($id)->delete();
        return response()->json(['data' => ['id' => $id], 'status' => 200]);
    }

    public function studentReport(int $studentId): JsonResponse
    {
        $grades = Grade::with('subject', 'exam')
            ->where('student_id', $studentId)
            ->get();

        $average = $grades->count() > 0
            ? $grades->avg(fn($g) => ($g->score / $g->total_marks) * 100)
            : 0;

        return response()->json([
            'data' => [
                'studentId' => $studentId,
                'grades' => GradeResource::collection($grades),
                'totalSubjects' => $grades->count(),
                'average' => round($average, 2),
                'gradePoint' => round(($average / 100) * 4.0, 2),
            ],
            'status' => 200,
        ]);
    }
}
