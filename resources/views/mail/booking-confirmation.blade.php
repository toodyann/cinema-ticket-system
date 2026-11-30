Підтверджено бронювання №{{ $booking->id }}.

Фільм: {{ $booking->screening->movie->title }}
Сеанс: {{ $booking->screening->starts_at->timezone('Europe/Kyiv')->format('d.m.Y H:i') }}
Ряд {{ $booking->seat->row_label }}, місце {{ $booking->seat->number }}.
