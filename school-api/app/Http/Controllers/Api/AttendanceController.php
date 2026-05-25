<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AttendanceResource;
use App\Models\Attendance;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Attendance::with('student', 'class', 'subject');
        if ($request->studentId) {
            $query->where('student_id', $request->studentId);
        }
        if ($request->classId) {
            $query->where('class_id', $request->classId);
        }
        if ($request->subjectId) {
            $query->where('subject_id', $request->subjectId);
        }
        if ($request->date) {
            $query->where('date', $request->date);
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }
        $records = $query->paginate($request->perPage ?? 20);
        return response()->json([
            'data' => AttendanceResource::collection($records->items()),
            'total' => $records->total(),
            'page' => $records->currentPage(),
            'perPage' => $records->perPage(),
            'totalPages' => $records->lastPage(),
            'status' => 200,
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $record = Attendance::with('student', 'class', 'subject')->findOrFail($id);
        return response()->json(['data' => new AttendanceResource($record), 'status' => 200]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'studentId' => 'required|exists:students,id',
            'classId' => 'required|exists:classes,id',
            'subjectId' => 'nullable|exists:subjects,id',
            'date' => 'required|date',
            'status' => 'required|string|in:present,absent,late,excused',
            'remarks' => 'nullable|string',
        ]);
        $record = Attendance::create([
            'student_id' => $data['studentId'],
            'class_id' => $data['classId'],
            'subject_id' => $data['subjectId'] ?? null,
            'date' => $data['date'],
            'status' => $data['status'],
            'remarks' => $data['remarks'] ?? '',
        ]);
        return response()->json(['data' => new AttendanceResource($record), 'status' => 200, 'message' => 'Success']);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $record = Attendance::findOrFail($id);
        $data = $request->validate([
            'studentId' => 'sometimes|exists:students,id',
            'classId' => 'sometimes|exists:classes,id',
            'subjectId' => 'nullable|exists:subjects,id',
            'date' => 'sometimes|date',
            'status' => 'sometimes|string|in:present,absent,late,excused',
            'remarks' => 'nullable|string',
        ]);
        $record->update([
            'student_id' => $data['studentId'] ?? $record->student_id,
            'class_id' => $data['classId'] ?? $record->class_id,
            'subject_id' => array_key_exists('subjectId', $data) ? $data['subjectId'] : $record->subject_id,
            'date' => $data['date'] ?? $record->date,
            'status' => $data['status'] ?? $record->status,
            'remarks' => array_key_exists('remarks', $data) ? $data['remarks'] : $record->remarks,
        ]);
        return response()->json(['data' => new AttendanceResource($record->fresh()), 'status' => 200]);
    }

    public function destroy(int $id): JsonResponse
    {
        Attendance::findOrFail($id)->delete();
        return response()->json(['data' => ['id' => $id], 'status' => 200]);
    }

    public function markBulk(Request $request): JsonResponse
    {
        $data = $request->validate([
            'records' => 'required|array',
            'records.*.studentId' => 'required|exists:students,id',
            'records.*.classId' => 'required|exists:classes,id',
            'records.*.subjectId' => 'nullable|exists:subjects,id',
            'records.*.date' => 'required|date',
            'records.*.status' => 'required|string|in:present,absent,late,excused',
            'records.*.remarks' => 'nullable|string',
        ]);

        $ids = [];
        foreach ($data['records'] as $r) {
            $record = Attendance::updateOrCreate(
                [
                    'student_id' => $r['studentId'],
                    'class_id' => $r['classId'],
                    'date' => $r['date'],
                ],
                [
                    'subject_id' => $r['subjectId'] ?? null,
                    'status' => $r['status'],
                    'remarks' => $r['remarks'] ?? '',
                ]
            );
            $ids[] = $record->id;
        }

        $records = Attendance::whereIn('id', $ids)->with('student', 'class', 'subject')->get();

        return response()->json([
            'data' => AttendanceResource::collection($records),
            'status' => 200,
            'message' => 'Success',
        ]);
    }
}
