<?php

namespace App\Services;

use App\DAO\GenreDAO;
use App\Models\Genre;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class GenreService
{
    public function __construct(private readonly GenreDAO $genres)
    {
    }

    public function paginate(): LengthAwarePaginator
    {
        return $this->genres->paginate();
    }

    public function all(): Collection
    {
        return $this->genres->all();
    }

    public function find(int $id): Genre
    {
        return $this->genres->find($id);
    }

    public function create(array $data): Genre
    {
        return $this->genres->create($data);
    }

    public function update(Genre $genre, array $data): Genre
    {
        return $this->genres->update($genre, $data);
    }

    public function delete(Genre $genre): void
    {
        $this->genres->delete($genre);
    }
}
