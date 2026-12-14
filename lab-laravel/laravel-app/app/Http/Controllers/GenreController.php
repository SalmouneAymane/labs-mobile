<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use App\Services\GenreService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GenreController extends Controller
{
    public function __construct(private readonly GenreService $genres)
    {
    }

    public function index(): View
    {
        return view('genres.index', ['genres' => $this->genres->paginate()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:genres,name'],
        ]);

        $this->genres->create($data);

        return to_route('genres.index')->with('success', 'Genre created successfully.');
    }

    public function update(Request $request, Genre $genre): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:genres,name,'.$genre->id],
        ]);

        $this->genres->update($genre, $data);

        return to_route('genres.index')->with('success', 'Genre updated successfully.');
    }

    public function destroy(Genre $genre): RedirectResponse
    {
        $this->genres->delete($genre);

        return to_route('genres.index')->with('success', 'Genre deleted successfully.');
    }
}
