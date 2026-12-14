<?php

namespace App\DAO;

use App\Models\Genre;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GenreDAO
{
    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return Genre::query()->orderBy('name')->paginate($perPage);
    }

    public function all()
    {
        return Genre::query()->orderBy('name')->get();
    }

    public function find(int $id): Genre
    {
        return Genre::query()->findOrFail($id);
    }

    public function create(array $data): Genre
    {
        return Genre::query()->create($data);
    }

    public function update(Genre $genre, array $data): Genre
    {
        $genre->update($data);

        return $genre->refresh();
    }

    public function delete(Genre $genre): void
    {
        $genre->delete();
    }
}
