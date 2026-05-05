<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    public function index()
    {
        $movies = Movie::with('characters')->orderBy('release_date', 'desc')->get();

        return response()->json([
            'success' => true,
            'data'    => $movies,
            'total'   => $movies->count(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'classification' => 'required|in:drama,action,suspense,comedy,sci-fi,horror,romance,animation,documentary,other',
            'release_date'   => 'required|date',
            'review'         => 'required|string',
            'season'         => 'nullable|integer|min:1',
        ]);

        $movie = Movie::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Película/Serie creada exitosamente.',
            'data'    => $movie,
        ], 201);
    }

    public function show($id)
    {
        $movie = Movie::with('characters')->find($id);

        if (!$movie) {
            return response()->json([
                'success' => false,
                'message' => 'No encontrada.',
            ], 404);
        }

        return response()->json(['success' => true, 'data' => $movie]);
    }

    public function update(Request $request, $id)
    {
        $movie = Movie::find($id);

        if (!$movie) {
            return response()->json([
                'success' => false,
                'message' => 'No encontrada.',
            ], 404);
        }

        $movie->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Actualizada exitosamente.',
            'data'    => $movie,
        ]);
    }

    public function destroy($id)
    {
        $movie = Movie::find($id);

        if (!$movie) {
            return response()->json([
                'success' => false,
                'message' => 'No encontrada.',
            ], 404);
        }

        $movie->delete();

        return response()->json([
            'success' => true,
            'message' => 'Eliminada exitosamente.',
        ]);
    }
}