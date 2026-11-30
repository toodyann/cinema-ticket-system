@extends('layout')

@section('content')
    <h1>Бронювання №{{ $booking->id }}</h1>
    <p>{{ $booking->screening->movie->title }}</p>
    <p>{{ $booking->screening->starts_at->timezone('Europe/Kyiv')->format('d.m.Y H:i') }}</p>
    <p>Ряд {{ $booking->seat->row_label }}, місце {{ $booking->seat->number }}</p>
    <p>Вартість: {{ number_format($booking->price_cents / 100, 2, ',', ' ') }} грн</p>
@endsection
