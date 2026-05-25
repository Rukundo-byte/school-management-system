<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TimetableEntryResource;
use App\Models\TimetableEntry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TimetableController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = TimetableEntry::with('subject', 'class', 'teacher');
        if ($request->classId) {
            $query->where('class_id', $request->classId);
        }
        if ($request->teacherId) {
            $query->where('teacher_id', $request->teacherId);
        }
        if ($request->subjectId) {
            $query->where('subject_id', $request->subjectId);
        }
        if ($request->dayOfWeek) {
            $query->where('day_of_week', $request->dayOfWeek);
        }
        $entries = $query->paginate($request->perPage ?? 50);
        return response()->json([
            'data' => TimetableEntryResource::collection($entries->items()),
            'total' => $entries->total(),
            'page' => $entries->currentPage(),
            'perPage' => $entries->perPage(),
            'totalPages' => $entries->lastPage(),
            'status' => 200,
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $entry = TimetableEntry::with('subject', 'class', 'teacher')->findOrFail($id);
        return response()->json(['data' => new TimetableEntryResource($entry), 'status' => 200]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'classId' => 'required|exists:classes,id',
            'subjectId' => 'required|exists:subjects,id',
            'teacherId' => 'required|exists:users,id',
            'dayOfWeek' => 'required|string',
            'startTime' => 'required|string',
            'endTime' => 'required|string',
            'room' => 'nullable|string',
        ]);
        $entry = TimetableEntry::create([
            'class_id' => $data['classId'],
            'subject_id' => $data['subjectId'],
            'teacher_id' => $data['teacherId'],
            'day_of_week' => $data['dayOfWeek'],
            'start_time' => $data['startTime'],
            'end_time' => $data['endTime'],
            'room' => $data['room'] ?? null,
        ]);
        return response()->json(['data' => new TimetableEntryResource($entry), 'status' => 200, 'message' => 'Success']);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $entry = TimetableEntry::findOrFail($id);
        $data = $request->validate([
            'classId' => 'sometimes|exists:classes,id',
            'subjectId' => 'sometimes|exists:subjects,id',
            'teacherId' => 'sometimes|exists:users,id',
            'dayOfWeek' => 'sometimes|string',
            'startTime' => 'sometimes|string',
            'endTime' => 'sometimes|string',
            'room' => 'nullable|string',
        ]);
        $entry->update([
            'class_id' => $data['classId'] ?? $entry->class_id,
            'subject_id' => $data['subjectId'] ?? $entry->subject_id,
            'teacher_id' => $data['teacherId'] ?? $entry->teacher_id,
            'day_of_week' => $data['dayOfWeek'] ?? $entry->day_of_week,
            'start_time' => $data['startTime'] ?? $entry->start_time,
            'end_time' => $data['endTime'] ?? $entry->end_time,
            'room' => array_key_exists('room', $data) ? $data['room'] : $entry->room,
        ]);
        return response()->json(['data' => new TimetableEntryResource($entry->fresh()), 'status' => 200]);
    }

    public function destroy(int $id): JsonResponse
    {
        TimetableEntry::findOrFail($id)->delete();
        return response()->json(['data' => ['id' => $id], 'status' => 200]);
    }
}
