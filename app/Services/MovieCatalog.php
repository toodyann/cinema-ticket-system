<?php

namespace App\Services;

use App\DTOs\MovieFilter;
use App\Models\Movie;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class MovieCatalog
{
    public function paginate(MovieFilter $filters): LengthAwarePaginator
    {
        return Movie::query()
            ->published()
            ->inGenre($filters->genre)
            ->alphabetical()
            ->withCount('upcomingScreenings')
            ->paginate(12)
            ->appends(['genre' => $filters->genre]);
    }

    public function show(Movie $movie): Movie
    {
        if (! $movie->published) {
            throw (new ModelNotFoundException)->setModel(Movie::class, [$movie->id]);
        }

        return $movie->load(['upcomingScreenings.hall.seats']);
    }
}
