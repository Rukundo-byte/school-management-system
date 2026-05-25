<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = User::with('school')->where('role', 'school_admin');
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
        $admins = $query->paginate($request->perPage ?? 20);
        return response()->json([
            'data' => UserResource::collection($admins->items()),
            'total' => $admins->total(),
            'page' => $admins->currentPage(),
            'perPage' => $admins->perPage(),
            'totalPages' => $admins->lastPage(),
            'status' => 200,
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $admin = User::with('school')->where('role', 'school_admin')->findOrFail($id);
        return response()->json(['data' => new UserResource($admin), 'status' => 200]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'firstName' => 'required|string',
            'lastName' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'phone' => 'nullable|string',
            'schoolName' => 'nullable|string',
            'schoolId' => 'nullable|exists:schools,id',
            'status' => 'sometimes|string',
        ]);

        $admin = User::create([
            'name' => $data['firstName'] . ' ' . $data['lastName'],
            'first_name' => $data['firstName'],
            'last_name' => $data['lastName'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'school_admin',
            'phone' => $data['phone'] ?? null,
            'school_id' => $data['schoolId'] ?? null,
            'status' => $data['status'] ?? 'active',
        ]);

        return response()->json(['data' => new UserResource($admin), 'status' => 200, 'message' => 'Success']);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $admin = User::where('role', 'school_admin')->findOrFail($id);
        $data = $request->validate([
            'firstName' => 'sometimes|string',
            'lastName' => 'sometimes|string',
            'email' => 'sometimes|email|unique:users,email,' . $id,
            'phone' => 'nullable|string',
            'schoolName' => 'nullable|string',
            'status' => 'sometimes|string',
        ]);

        $admin->update([
            'name' => $data['firstName'] . ' ' . $data['lastName'] ?? $admin->name,
            'first_name' => $data['firstName'] ?? $admin->first_name,
            'last_name' => $data['lastName'] ?? $admin->last_name,
            'email' => $data['email'] ?? $admin->email,
            'phone' => array_key_exists('phone', $data) ? $data['phone'] : $admin->phone,
            'status' => $data['status'] ?? $admin->status,
        ]);

        return response()->json(['data' => new UserResource($admin->fresh()), 'status' => 200]);
    }

    public function destroy(int $id): JsonResponse
    {
        User::where('role', 'school_admin')->findOrFail($id)->delete();
        return response()->json(['data' => ['id' => $id], 'status' => 200]);
    }

    public function toggleStatus(int $id): JsonResponse
    {
        $admin = User::where('role', 'school_admin')->findOrFail($id);
        $admin->update(['status' => $admin->status === 'active' ? 'inactive' : 'active']);
        return response()->json(['data' => new UserResource($admin->fresh()), 'status' => 200]);
    }
}
