<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'role' => 'nullable|string|in:super_admin,school_admin,teacher,student,parent,librarian,accountant',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Invalid email or password'],
            ]);
        }

        if ($request->role && $user->role !== $request->role) {
            throw ValidationException::withMessages([
                'role' => ['No ' . $request->role . ' account found with this email'],
            ]);
        }

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'data' => [
                'user' => new UserResource($user),
                'token' => $token,
            ],
            'status' => 200,
            'message' => 'Success',
        ]);
    }

    public function register(Request $request): JsonResponse
    {
        $request->validate([
            'firstName' => 'required|string',
            'lastName' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role' => 'sometimes|string',
            'schoolId' => 'sometimes|exists:schools,id',
        ]);

        $user = User::create([
            'name' => $request->firstName . ' ' . $request->lastName,
            'first_name' => $request->firstName,
            'last_name' => $request->lastName,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role ?? 'school_admin',
            'school_id' => $request->schoolId,
            'status' => 'active',
        ]);

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'data' => [
                'user' => new UserResource($user),
                'token' => $token,
            ],
            'status' => 200,
            'message' => 'Success',
        ]);
    }

    public function user(Request $request): JsonResponse
    {
        return response()->json([
            'data' => [
                'user' => new UserResource($request->user()),
            ],
            'status' => 200,
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'data' => ['message' => 'Logged out successfully'],
            'status' => 200,
        ]);
    }

    public function forgotPassword(Request $request): JsonResponse
    {
        $request->validate(['email' => 'required|email']);

        $status = Password::sendResetLink($request->only('email'));

        return response()->json([
            'data' => ['message' => __($status)],
            'status' => 200,
        ]);
    }

    public function resetPassword(Request $request): JsonResponse
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:6|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->save();
            }
        );

        return response()->json([
            'data' => ['message' => __($status)],
            'status' => 200,
        ]);
    }

    public function impersonate(Request $request, int $id): JsonResponse
    {
        $currentUser = $request->user();

        if ($currentUser->role !== 'super_admin') {
            return response()->json(['message' => 'Unauthorized', 'status' => 403], 403);
        }

        $target = User::findOrFail($id);
        $token = $target->createToken('api-token')->plainTextToken;

        return response()->json([
            'data' => [
                'user' => new UserResource($target),
                'token' => $token,
            ],
            'status' => 200,
            'message' => 'Impersonating ' . $target->first_name . ' ' . $target->last_name,
        ]);
    }
}
