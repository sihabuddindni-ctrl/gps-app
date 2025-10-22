<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::all();
        return response()->json([
            'status' => true,
            'message' => 'Data buku berhasil ditemukan',
            'data' => $books
        ]);
    }
    
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title'  => 'required|string|max:255',
            'author' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $book = Book::create([
            'title'  => $request->title,
            'author' => $request->author,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Buku baru berhasil ditambahkan',
            'data'    => $book,
        ], 201);
    }

    public function show($id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'status' => false,
                'message' => 'Data buku tidak ditemukan'
            ], 404);
        }
        
        return response()->json([
            'status' => true,
            'message' => 'Detail data buku',
            'data' => $book
        ]);
    }

    public function update(Request $request, $id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'status' => false,
                'message' => 'Data buku tidak ditemukan'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'title'  => 'required|string|max:255',
            'author' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $book->update([
            'title'  => $request->title,
            'author' => $request->author,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Data buku berhasil diupdate',
            'data' => $book
        ]);
    }

    public function destroy($id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'status' => false,
                'message' => 'Data buku tidak ditemukan'
            ], 404);
        }

        $book->delete();

        return response()->json([
            'status' => true,
            'message' => 'Data buku berhasil dihapus'
        ]);
    }
}