<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\FeeResource;
use App\Models\Fee;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FeeController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Fee::with('class');
        if ($request->search) {
            $q = $request->search;
            $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                  ->orWhere('type', 'like', "%{$q}%");
            });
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
        $fees = $query->paginate($request->perPage ?? 20);
        return response()->json([
            'data' => FeeResource::collection($fees->items()),
            'total' => $fees->total(),
            'page' => $fees->currentPage(),
            'perPage' => $fees->perPage(),
            'totalPages' => $fees->lastPage(),
            'status' => 200,
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $fee = Fee::with('class')->findOrFail($id);
        return response()->json(['data' => new FeeResource($fee), 'status' => 200]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => 'required|string',
            'schoolId' => 'required|exists:schools,id',
            'classId' => 'nullable|exists:classes,id',
            'amount' => 'required|numeric',
            'dueDate' => 'nullable|date',
            'term' => 'nullable|string',
            'academicYear' => 'nullable|string',
            'type' => 'nullable|string',
            'description' => 'nullable|string',
            'status' => 'sometimes|string',
        ]);
        $fee = Fee::create([
            'name' => $data['name'],
            'school_id' => $data['schoolId'],
            'class_id' => $data['classId'] ?? null,
            'amount' => $data['amount'],
            'due_date' => $data['dueDate'] ?? null,
            'term' => $data['term'] ?? null,
            'academic_year' => $data['academicYear'] ?? null,
            'type' => $data['type'] ?? 'tuition',
            'description' => $data['description'] ?? null,
            'status' => $data['status'] ?? 'active',
        ]);
        return response()->json(['data' => new FeeResource($fee), 'status' => 200, 'message' => 'Success']);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $fee = Fee::findOrFail($id);
        $data = $request->validate([
            'name' => 'sometimes|string',
            'amount' => 'sometimes|numeric',
            'dueDate' => 'nullable|date',
            'term' => 'nullable|string',
            'academicYear' => 'nullable|string',
            'type' => 'nullable|string',
            'description' => 'nullable|string',
            'status' => 'sometimes|string',
        ]);
        $fee->update([
            'name' => $data['name'] ?? $fee->name,
            'amount' => $data['amount'] ?? $fee->amount,
            'due_date' => array_key_exists('dueDate', $data) ? $data['dueDate'] : $fee->due_date,
            'term' => array_key_exists('term', $data) ? $data['term'] : $fee->term,
            'academic_year' => array_key_exists('academicYear', $data) ? $data['academicYear'] : $fee->academic_year,
            'type' => $data['type'] ?? $fee->type,
            'description' => array_key_exists('description', $data) ? $data['description'] : $fee->description,
            'status' => $data['status'] ?? $fee->status,
        ]);
        return response()->json(['data' => new FeeResource($fee->fresh()), 'status' => 200]);
    }

    public function destroy(int $id): JsonResponse
    {
        Fee::findOrFail($id)->delete();
        return response()->json(['data' => ['id' => $id], 'status' => 200]);
    }
}
