<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Author;

class AuthorController extends Controller
{
    // READ ALL DATA
    public function index()
    {
        $authors = Author::all();

        return response()->json([
            'success' => true,
            'message' => 'List Data Author',
            'data' => $authors
        ], 200);
    }

    // CREATE DATA
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'bio' => 'nullable|string'
        ]);

        $author = Author::create([
            'name' => $request->name,
            'bio' => $request->bio
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Author berhasil ditambahkan',
            'data' => $author
        ], 201);
    }
}
