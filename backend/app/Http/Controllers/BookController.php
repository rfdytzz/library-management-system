<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index () {
        $data = Book::with('category')->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    public function store (Request $request) {
        $data = $request->validate([
            'title' => 'required|unique:books,title',
            'author' => 'required',
            'isbn' => 'required',
            'stock' => 'nullable|numeric',
            'category_id' => 'required',
            'photo' => 'nullable|mimes:png,jpg,jpeg,webp'
        ]);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('books', 'public');
        }

        Book::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Book successfully added'
        ], 201);
    }

    public function show ($id) {
        $data = Book::with('category')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    public function update (Request $request, $id) {
        $data = $request->validate([
            'title' => 'required',
            'author' => 'required',
            'isbn' => 'required',
            'stock' => 'nullable|numeric',
            'category_id' => 'required',
            'photo' => 'nullable|mimes:png,jpg,jpeg,webp'
        ]);

        $book = Book::findOrFail($id);

        if ($request->hasFile('photo')) {
            if ($book->photo && Storage::disk('public')->exists($book->photo)) {
                Storage::disk('public')->delete($book->photo);
            }

            $data['photo'] = $request->file('photo')->store('books', 'public');
        }

        if (!isset($data['stock'])) {
            $data['stock'] = $book->stock;
        }

        $book->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Book successfully edited'
        ]);
    }

    public function destroy ($id) {
        $book = Book::findOrFail($id);
        $book->delete();

        return response()->json([
            'success' => true,
            'message' => 'Book successfully deleted'
        ]);
    }
}
