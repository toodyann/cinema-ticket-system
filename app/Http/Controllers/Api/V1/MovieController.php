<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Requests\ListMoviesRequest;
use App\Http\Resources\MovieResource;
use App\Models\Movie;
use App\Services\MovieCatalog;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MovieController
{
    public function __construct(private readonly MovieCatalog $catalog) {}

    public function index(ListMoviesRequest $request): AnonymousResourceCollection
    {
        return MovieResource::collection($this->catalog->paginate($request->filters()));
    }

    public function show(Movie $movie): MovieResource
    {
        return new MovieResource($this->catalog->show($movie));
    }
}
