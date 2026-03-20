<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;

// Angeliani Junitaviana Herman
// 245150700111021

class MovieController extends Controller
{
    /**
     * Menampilkan semua daftar film.
     */
    public function index()
    {
        return response()->json([
            'status' => 'success',
            'data' => Movie::all()
        ], 200);
    }

    /**
     * Menambahkan data film baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required',
            'director' => 'required',
            'year' => 'required|integer',
            'description' => 'required'
        ]);

        $movie = Movie::create($validated);

        return response()->json([
            'status' => 'success',
            'data' => $movie
        ], 201);
    }

    /**
     * Menampilkan detail satu film berdasarkan ID.
     */
    public function show(Movie $movie)
    {
        return response()->json([
            'status' => 'success',
            'data' => $movie
        ], 200);
    }

    /**
     * Memperbarui data film berdasarkan ID.
     */
    public function update(Request $request, Movie $movie)
    {
        $validated = $request->validate([
            'title' => 'sometimes|required',
            'director' => 'sometimes|required',
            'year' => 'sometimes|required|integer',
            'description' => 'sometimes|required'
        ]);

        $movie->update($validated);

        return response()->json([
            'status' => 'success',
            'data' => $movie
        ], 200);
    }

    /**
     * Menghapus film berdasarkan ID.
     */
    public function destroy(Movie $movie)
    {
        $movie->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Movie berhasil dihapus'
        ], 200);
    }
}