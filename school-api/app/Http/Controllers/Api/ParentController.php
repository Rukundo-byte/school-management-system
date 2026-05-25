<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ParentResource;
use App\Models\Parent_;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ParentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Parent_::with('students');
        if ($request->search) {
            $q = $request->search;
            $query->where(function ($w) use ($q) {
                $w->where('first_name', 'like', "%{$q}%")
                  ->orWhere('last_name', 'like', "%{$q}%")
                  ->orWhere('email', 'like', "%{$q}%");
            });
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }
        $parents = $query->paginate($request->perPage ?? 20);
        return response()->json([
            'data' => ParentResource::collection($parents->items()),
            'total' => $parents->total(),
            'page' => $parents->currentPage(),
            'perPage' => $parents->perPage(),
            'totalPages' => $parents->lastPage(),
            'status' => 200,
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $parent = Parent_::with('students')->findOrFail($id);
        return response()->json(['data' => new ParentResource($parent), 'status' => 200]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'firstName' => 'required|string',
            'lastName' => 'required|string',
            'email' => 'nullable|email|unique:parents,email',
            'phone' => 'nullable|string',
            'occupation' => 'nullable|string',
            'address' => 'nullable|string',
            'status' => 'sometimes|string',
            'studentIds' => 'nullable|array',
            'studentIds.*' => 'exists:students,id',
        ]);
        $parent = Parent_::create([
            'first_name' => $data['firstName'],
            'last_name' => $data['lastName'],
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'occupation' => $data['occupation'] ?? null,
            'address' => $data['address'] ?? null,
            'status' => $data['status'] ?? 'active',
        ]);
        if (!empty($data['studentIds'])) {
            $parent->students()->sync($data['studentIds']);
        }
        return response()->json(['data' => new ParentResource($parent->load('students')), 'status' => 200, 'message' => 'Success']);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $parent = Parent_::findOrFail($id);
        $data = $request->validate([
            'firstName' => 'sometimes|string',
            'lastName' => 'sometimes|string',
            'email' => 'nullable|email|unique:parents,email,' . $id,
            'phone' => 'nullable|string',
            'occupation' => 'nullable|string',
            'address' => 'nullable|string',
            'status' => 'sometimes|string',
            'studentIds' => 'nullable|array',
            'studentIds.*' => 'exists:students,id',
        ]);
        $parent->update([
            'first_name' => $data['firstName'] ?? $parent->first_name,
            'last_name' => $data['lastName'] ?? $parent->last_name,
            'email' => array_key_exists('email', $data) ? $data['email'] : $parent->email,
            'phone' => array_key_exists('phone', $data) ? $data['phone'] : $parent->phone,
            'occupation' => array_key_exists('occupation', $data) ? $data['occupation'] : $parent->occupation,
            'address' => array_key_exists('address', $data) ? $data['address'] : $parent->address,
            'status' => $data['status'] ?? $parent->status,
        ]);
        if (array_key_exists('studentIds', $data)) {
            $parent->students()->sync($data['studentIds'] ?? []);
        }
        return response()->json(['data' => new ParentResource($parent->fresh()->load('students')), 'status' => 200]);
    }

    public function destroy(int $id): JsonResponse
    {
        Parent_::findOrFail($id)->delete();
        return response()->json(['data' => ['id' => $id], 'status' => 200]);
    }
}
