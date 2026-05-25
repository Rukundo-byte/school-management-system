<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MessageResource;
use App\Models\Message;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Message::with('fromUser', 'toUser');
        if ($request->userId) {
            $query->where(function ($w) use ($request) {
                $w->where('from_user_id', $request->userId)
                  ->orWhere('to_user_id', $request->userId);
            });
        }
        if ($request->read !== null) {
            $query->where('read', $request->read);
        }
        $query->orderBy('created_at', 'desc');
        $messages = $query->paginate($request->perPage ?? 20);
        return response()->json([
            'data' => MessageResource::collection($messages->items()),
            'total' => $messages->total(),
            'page' => $messages->currentPage(),
            'perPage' => $messages->perPage(),
            'totalPages' => $messages->lastPage(),
            'status' => 200,
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $message = Message::with('fromUser', 'toUser')->findOrFail($id);
        return response()->json(['data' => new MessageResource($message), 'status' => 200]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'fromUserId' => 'required|exists:users,id',
            'toUserId' => 'required|exists:users,id',
            'subject' => 'required|string',
            'body' => 'required|string',
        ]);
        $message = Message::create([
            'from_user_id' => $data['fromUserId'],
            'to_user_id' => $data['toUserId'],
            'subject' => $data['subject'],
            'body' => $data['body'],
            'read' => false,
        ]);
        return response()->json(['data' => new MessageResource($message->load('fromUser', 'toUser')), 'status' => 200, 'message' => 'Success']);
    }

    public function markAsRead(int $id): JsonResponse
    {
        $message = Message::findOrFail($id);
        $message->update(['read' => true]);
        return response()->json(['data' => new MessageResource($message->fresh()), 'status' => 200]);
    }

    public function destroy(int $id): JsonResponse
    {
        Message::findOrFail($id)->delete();
        return response()->json(['data' => ['id' => $id], 'status' => 200]);
    }
}
