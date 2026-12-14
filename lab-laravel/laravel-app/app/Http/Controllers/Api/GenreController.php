<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Genre;
use App\Services\GenreService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GenreController extends Controller
{
    public function __construct(private readonly GenreService $genres)
    {
    }

    public function index(): JsonResponse
    {
        return response()->json($this->genres->all());
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:genres,name'],
        ]);

        return response()->json($this->genres->create($data), 201);
    }

    public function show(Genre $genre): JsonResponse
    {
        return response()->json($genre);
    }

    public function update(Request $request, Genre $genre): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:genres,name,'.$genre->id],
        ]);

        return response()->json($this->genres->update($genre, $data));
    }

    public function destroy(Genre $genre): JsonResponse
    {
        $this->genres->delete($genre);

        return response()->json(['message' => 'Genre deleted successfully.']);
    }
}
