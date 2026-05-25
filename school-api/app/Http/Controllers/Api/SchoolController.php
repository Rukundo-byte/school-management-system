<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\School;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SchoolController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = School::query();
        if ($request->search) {
            $q = $request->search;
            $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%");
            });
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }
        $schools = $query->paginate($request->perPage ?? 20);
        return response()->json([
            'data' => $schools->items(),
            'total' => $schools->total(),
            'page' => $schools->currentPage(),
            'perPage' => $schools->perPage(),
            'totalPages' => $schools->lastPage(),
            'status' => 200,
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $school = School::findOrFail($id);
        return response()->json(['data' => $school, 'status' => 200]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => 'required|string',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'status' => 'sometimes|string',
        ]);
        $school = School::create($data);
        return response()->json(['data' => $school, 'status' => 200, 'message' => 'Success']);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $school = School::findOrFail($id);
        $data = $request->validate([
            'name' => 'sometimes|string',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'status' => 'sometimes|string',
        ]);
        $school->update($data);
        return response()->json(['data' => $school, 'status' => 200]);
    }

    public function destroy(int $id): JsonResponse
    {
        School::findOrFail($id)->delete();
        return response()->json(['data' => ['id' => $id], 'status' => 200]);
    }
}
