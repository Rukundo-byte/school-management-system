<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LibraryBookResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'author' => $this->author,
            'isbn' => $this->isbn,
            'publisher' => $this->publisher,
            'year' => $this->year,
            'category' => $this->category,
            'copies' => $this->copies,
            'availableCopies' => $this->available_copies,
            'shelf' => $this->shelf,
            'status' => $this->status,
            'createdAt' => $this->created_at,
        ];
    }
}
