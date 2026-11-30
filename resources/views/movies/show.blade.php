@extends('layout')

@section('title', $movie->title)
@section('content')
    <h1>{{ $movie->title }}</h1>
    <p>{{ $movie->synopsis }}</p>
    <h2>Сеанси</h2>
    @forelse ($movie->upcomingScreenings as $screening)
        <article>
            <p>{{ $screening->starts_at->timezone('Europe/Kyiv')->format('d.m.Y H:i') }} · {{ $screening->hall->name }} · {{ number_format($screening->price_cents / 100, 2, ',', ' ') }} грн</p>
            @auth
                <form method="post" action="{{ route('bookings.store') }}">
                    @csrf
                    <input type="hidden" name="screening_id" value="{{ $screening->id }}">
                    <label for="seat-{{ $screening->id }}">Місце</label>
                    <select id="seat-{{ $screening->id }}" name="seat_id" required>
                        @foreach ($screening->hall->seats as $seat)
                            <option value="{{ $seat->id }}">Ряд {{ $seat->row_label }}, місце {{ $seat->number }}</option>
                        @endforeach
                    </select>
                    <button type="submit">Забронювати</button>
                </form>
            @else
                <a href="{{ route('login') }}">Увійти для бронювання</a>
            @endauth
        </article>
    @empty
        <p>Майбутніх сеансів немає.</p>
    @endforelse
@endsection
