<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MessageResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'fromUserId' => $this->from_user_id,
            'toUserId' => $this->to_user_id,
            'fromUserName' => $this->fromUser ? $this->fromUser->first_name . ' ' . $this->fromUser->last_name : null,
            'toUserName' => $this->toUser ? $this->toUser->first_name . ' ' . $this->toUser->last_name : null,
            'subject' => $this->subject,
            'body' => $this->body,
            'read' => $this->read,
            'timestamp' => $this->created_at,
        ];
    }
}
