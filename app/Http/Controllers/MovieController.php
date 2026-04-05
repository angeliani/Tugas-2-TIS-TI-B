<?php

// Angeliani Junitaviana Herman
// 245150700111021

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    public function index()
    {
        $movies = Movie::all();
        return response()->json($movies);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'director' => 'required|string|max:255',
            'year' => 'required|integer|min:1900|max:2026',
        ]);

        $movie = Movie::create($request->all());
        return response()->json($movie, 201);
    }

    public function show(string $id)
    {
        $movie = Movie::find($id);
        
        if (!$movie) {
            return response()->json(['message' => 'Movie not found'], 404);
        }
        
        return response()->json($movie);
    }

    public function update(Request $request, string $id)
    {
        $movie = Movie::find($id);
        
        if (!$movie) {
            return response()->json(['message' => 'Movie not found'], 404);
        }

        $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'director' => 'sometimes|required|string|max:255',
            'year' => 'sometimes|required|integer|min:1900|max:2026',
        ]);

        $movie->update($request->all());
        return response()->json($movie);
    }

    public function destroy(string $id)
    {
        $movie = Movie::find($id);
        
        if (!$movie) {
            return response()->json(['message' => 'Movie not found'], 404);
        }

        $movie->delete();
        return response()->json(['message' => 'Movie deleted successfully']);
    }
}