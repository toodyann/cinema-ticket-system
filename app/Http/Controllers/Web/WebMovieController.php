<?php

namespace App\Http\Controllers\Web;

use App\Http\Requests\ListMoviesRequest;
use App\Models\Movie;
use App\Services\MovieCatalog;
use Illuminate\Contracts\View\View;

class WebMovieController
{
    public function __construct(private readonly MovieCatalog $catalog) {}

    public function index(ListMoviesRequest $request): View
    {
        return view('movies.index', ['movies' => $this->catalog->paginate($request->filters())]);
    }

    public function show(Movie $movie): View
    {
        return view('movies.show', ['movie' => $this->catalog->show($movie)]);
    }
}
