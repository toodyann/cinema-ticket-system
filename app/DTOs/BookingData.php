<?php

namespace App\DTOs;

final readonly class BookingData
{
    public function __construct(
        public int $screeningId,
        public int $seatId,
    ) {}
}
