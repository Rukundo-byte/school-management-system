<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\LibraryBookResource;
use App\Models\LibraryBook;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LibraryController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = LibraryBook::query();
        if ($request->search) {
            $q = $request->search;
            $query->where(function ($w) use ($q) {
                $w->where('title', 'like', "%{$q}%")
                  ->orWhere('author', 'like', "%{$q}%")
                  ->orWhere('isbn', 'like', "%{$q}%");
            });
        }
        if ($request->category) {
            $query->where('category', $request->category);
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }
        $books = $query->paginate($request->perPage ?? 20);
        return response()->json([
            'data' => LibraryBookResource::collection($books->items()),
            'total' => $books->total(),
            'page' => $books->currentPage(),
            'perPage' => $books->perPage(),
            'totalPages' => $books->lastPage(),
            'status' => 200,
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $book = LibraryBook::findOrFail($id);
        return response()->json(['data' => new LibraryBookResource($book), 'status' => 200]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'title' => 'required|string',
            'author' => 'required|string',
            'isbn' => 'nullable|string|unique:library_books,isbn',
            'publisher' => 'nullable|string',
            'year' => 'nullable|integer',
            'category' => 'nullable|string',
            'copies' => 'nullable|integer',
            'shelf' => 'nullable|string',
            'status' => 'sometimes|string',
        ]);
        $copies = $data['copies'] ?? 1;
        $book = LibraryBook::create([
            'title' => $data['title'],
            'author' => $data['author'],
            'isbn' => $data['isbn'] ?? null,
            'publisher' => $data['publisher'] ?? null,
            'year' => $data['year'] ?? null,
            'category' => $data['category'] ?? null,
            'copies' => $copies,
            'available_copies' => $copies,
            'shelf' => $data['shelf'] ?? null,
            'status' => $data['status'] ?? 'available',
        ]);
        return response()->json(['data' => new LibraryBookResource($book), 'status' => 200, 'message' => 'Success']);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $book = LibraryBook::findOrFail($id);
        $data = $request->validate([
            'title' => 'sometimes|string',
            'author' => 'sometimes|string',
            'isbn' => 'nullable|string|unique:library_books,isbn,' . $id,
            'publisher' => 'nullable|string',
            'year' => 'nullable|integer',
            'category' => 'nullable|string',
            'copies' => 'nullable|integer',
            'shelf' => 'nullable|string',
            'status' => 'sometimes|string',
        ]);
        $book->update([
            'title' => $data['title'] ?? $book->title,
            'author' => $data['author'] ?? $book->author,
            'isbn' => array_key_exists('isbn', $data) ? $data['isbn'] : $book->isbn,
            'publisher' => array_key_exists('publisher', $data) ? $data['publisher'] : $book->publisher,
            'year' => array_key_exists('year', $data) ? $data['year'] : $book->year,
            'category' => array_key_exists('category', $data) ? $data['category'] : $book->category,
            'copies' => $data['copies'] ?? $book->copies,
            'shelf' => array_key_exists('shelf', $data) ? $data['shelf'] : $book->shelf,
            'status' => $data['status'] ?? $book->status,
        ]);
        if (isset($data['copies']) && $data['copies'] > $book->fresh()->available_copies) {
            $book->fresh()->update(['available_copies' => $data['copies']]);
        }
        return response()->json(['data' => new LibraryBookResource($book->fresh()), 'status' => 200]);
    }

    public function destroy(int $id): JsonResponse
    {
        LibraryBook::findOrFail($id)->delete();
        return response()->json(['data' => ['id' => $id], 'status' => 200]);
    }

    public function borrow(int $id, Request $request): JsonResponse
    {
        $book = LibraryBook::findOrFail($id);
        $request->validate(['studentId' => 'required|exists:students,id']);
        if ($book->available_copies <= 0) {
            return response()->json(['message' => 'No copies available', 'status' => 400], 400);
        }
        $book->decrement('available_copies');
        if ($book->fresh()->available_copies === 0) {
            $book->update(['status' => 'borrowed']);
        }
        return response()->json([
            'data' => ['bookId' => $id, 'studentId' => $request->studentId, 'borrowedAt' => now()->toISOString()],
            'status' => 200,
        ]);
    }

    public function returnBook(int $id): JsonResponse
    {
        $book = LibraryBook::findOrFail($id);
        $book->increment('available_copies');
        $book->update(['status' => 'available']);
        return response()->json([
            'data' => ['bookId' => $id, 'returnedAt' => now()->toISOString()],
            'status' => 200,
        ]);
    }
}
