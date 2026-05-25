<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\NotificationResource;
use App\Models\Notification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Notification::query();
        if ($request->userId) {
            $query->where('user_id', $request->userId);
        }
        if ($request->read !== null) {
            $query->where('read', $request->read);
        }
        if ($request->type) {
            $query->where('type', $request->type);
        }
        $query->orderBy('created_at', 'desc');
        $notifications = $query->paginate($request->perPage ?? 20);
        return response()->json([
            'data' => NotificationResource::collection($notifications->items()),
            'total' => $notifications->total(),
            'page' => $notifications->currentPage(),
            'perPage' => $notifications->perPage(),
            'totalPages' => $notifications->lastPage(),
            'status' => 200,
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $notification = Notification::findOrFail($id);
        return response()->json(['data' => new NotificationResource($notification), 'status' => 200]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'userId' => 'required|exists:users,id',
            'type' => 'nullable|string',
            'title' => 'required|string',
            'message' => 'required|string',
        ]);
        $notification = Notification::create([
            'user_id' => $data['userId'],
            'type' => $data['type'] ?? 'general',
            'title' => $data['title'],
            'message' => $data['message'],
            'read' => false,
        ]);
        return response()->json(['data' => new NotificationResource($notification), 'status' => 200, 'message' => 'Success']);
    }

    public function markAsRead(int $id): JsonResponse
    {
        $notification = Notification::findOrFail($id);
        $notification->update(['read' => true]);
        return response()->json(['data' => new NotificationResource($notification->fresh()), 'status' => 200]);
    }

    public function markAllRead(Request $request): JsonResponse
    {
        $query = Notification::query();
        if ($request->userId) {
            $query->where('user_id', $request->userId);
        }
        $query->update(['read' => true]);
        return response()->json(['data' => ['success' => true], 'status' => 200]);
    }

    public function destroy(int $id): JsonResponse
    {
        Notification::findOrFail($id)->delete();
        return response()->json(['data' => ['id' => $id], 'status' => 200]);
    }
}
