<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class BookController extends Controller
{
    /**
     * =====================================================================
     * POST /api/books  —  Add a new book
     * =====================================================================
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'title'          => 'required|string|max:255',
            'author'         => 'required|string|max:255',
            'cover_image'    => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'price'          => 'required|numeric|min:0',
            'published_date' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        $coverImagePath = null;
        if ($request->hasFile('cover_image')) {
            $coverImagePath = $request->file('cover_image')->store('covers', 'public');
        }

        $book = Book::create([
            'title'          => $request->title,
            'author'         => $request->author,
            'cover_image'    => $coverImagePath,
            'price'          => $request->price,
            'published_date' => $request->published_date,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Book created successfully.',
            'book'    => $book,
        ], 201);
    }

    /**
     * =====================================================================
     * GET /api/books  —  List all books with search & pagination
     * =====================================================================
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->get('per_page', 10);
        $search  = $request->get('search', '');

        $query = Book::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%");
            });
        }

        $books = $query->orderBy('created_at', 'desc')->paginate($perPage);

        return response()->json([
            'success' => true,
            'data'    => $books,
        ]);
    }

    /**
     * =====================================================================
     * GET /api/books/{id}  —  Fetch a single book by ID
     * =====================================================================
     */
    public function show(int $id): JsonResponse
    {
        $book = Book::find($id);

        if (! $book) {
            return response()->json([
                'success' => false,
                'message' => 'Book not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'book'    => $book,
        ]);
    }

    /**
     * =====================================================================
     * PUT /api/books/{id}  —  Update an existing book
     * =====================================================================
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $book = Book::find($id);

        if (! $book) {
            return response()->json([
                'success' => false,
                'message' => 'Book not found.',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'title'          => 'sometimes|string|max:255',
            'author'         => 'sometimes|string|max:255',
            'cover_image'    => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'price'          => 'sometimes|numeric|min:0',
            'published_date' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        if ($request->hasFile('cover_image')) {
            // Remove old image from storage
            if ($book->cover_image) {
                Storage::disk('public')->delete($book->cover_image);
            }
            $book->cover_image = $request->file('cover_image')->store('covers', 'public');
        }

        $book->fill($request->only(['title', 'author', 'price', 'published_date']));
        $book->save();

        return response()->json([
            'success' => true,
            'message' => 'Book updated successfully.',
            'book'    => $book,
        ]);
    }

    /**
     * =====================================================================
     * DELETE /api/books/{id}  —  Soft delete a book
     * =====================================================================
     */
    public function destroy(int $id): JsonResponse
    {
        $book = Book::find($id);

        if (! $book) {
            return response()->json([
                'success' => false,
                'message' => 'Book not found.',
            ], 404);
        }

        $book->delete(); // SoftDelete — populates deleted_at column

        return response()->json([
            'success' => true,
            'message' => 'Book soft-deleted successfully.',
        ]);
    }
}
