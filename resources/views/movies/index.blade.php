@extends('layout')

@section('content')
    <h1>Афіша кінотеатру</h1>
    <form method="get" action="{{ route('movies.index') }}">
        <label for="genre">Жанр</label>
        <select id="genre" name="genre">
            <option value="">Усі жанри</option>
            <option value="adventure" @selected(request('genre') === 'adventure')>Пригоди</option>
            <option value="drama" @selected(request('genre') === 'drama')>Драма</option>
        </select>
        <button type="submit">Показати</button>
    </form>
    @forelse ($movies as $movie)
        <article>
            <h2><a href="{{ route('movies.show', $movie) }}">{{ $movie->title }}</a></h2>
            <p>{{ $movie->synopsis }}</p>
            <p>Майбутні сеанси: {{ $movie->upcoming_screenings_count }}</p>
        </article>
    @empty
        <p>За цим жанром фільмів немає.</p>
    @endforelse
    @if ($movies->hasPages())
        <nav aria-label="Сторінки афіші">
            @if ($movies->previousPageUrl())
                <a href="{{ $movies->previousPageUrl() }}">Попередня</a>
            @endif
            <span>{{ $movies->currentPage() }} з {{ $movies->lastPage() }}</span>
            @if ($movies->nextPageUrl())
                <a href="{{ $movies->nextPageUrl() }}">Наступна</a>
            @endif
        </nav>
    @endif
@endsection
