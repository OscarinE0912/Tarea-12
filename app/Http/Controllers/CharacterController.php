<?php

namespace App\Http\Controllers;

use App\Models\Character;
use Illuminate\Http\Request;

class CharacterController extends Controller
{
    public function index()
    {
        $characters = Character::with('movies')->orderBy('name')->get();

        return response()->json([
            'success' => true,
            'data'    => $characters,
            'total'   => $characters->count(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'picture'     => 'nullable|string|max:500',
            'description' => 'required|string',
            'movie_ids'   => 'nullable|array',
            'movie_ids.*' => 'exists:movies,id',
        ]);

        $character = Character::create($request->only(['name', 'picture', 'description']));

        if ($request->has('movie_ids')) {
            $character->movies()->sync($request->movie_ids);
        }

        return response()->json([
            'success' => true,
            'message' => 'Personaje creado exitosamente.',
            'data'    => $character->load('movies'),
        ], 201);
    }

    public function show($id)
    {
        $character = Character::with('movies')->find($id);

        if (!$character) {
            return response()->json([
                'success' => false,
                'message' => 'Personaje no encontrado.',
            ], 404);
        }

        return response()->json(['success' => true, 'data' => $character]);
    }

    public function update(Request $request, $id)
    {
        $character = Character::find($id);

        if (!$character) {
            return response()->json([
                'success' => false,
                'message' => 'Personaje no encontrado.',
            ], 404);
        }

        $character->update($request->only(['name', 'picture', 'description']));

        if ($request->has('movie_ids')) {
            $character->movies()->sync($request->movie_ids);
        }

        return response()->json([
            'success' => true,
            'message' => 'Personaje actualizado exitosamente.',
            'data'    => $character->load('movies'),
        ]);
    }

    public function destroy($id)
    {
        $character = Character::find($id);

        if (!$character) {
            return response()->json([
                'success' => false,
                'message' => 'Personaje no encontrado.',
            ], 404);
        }

        $character->delete();

        return response()->json([
            'success' => true,
            'message' => 'Personaje eliminado exitosamente.',
        ]);
    }

    public function movies($id)
    {
        $character = Character::with('movies')->find($id);

        if (!$character) {
            return response()->json([
                'success' => false,
                'message' => 'Personaje no encontrado.',
            ], 404);
        }

        return response()->json([
            'success'   => true,
            'character' => $character->name,
            'movies'    => $character->movies,
            'total'     => $character->movies->count(),
        ]);
    }
}