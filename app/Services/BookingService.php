<?php

namespace App\Services;

use App\DTOs\BookingData;
use App\Jobs\SendBookingConfirmation;
use App\Models\Booking;
use App\Models\Screening;
use App\Models\Seat;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingService
{
    public function reserve(User $user, BookingData $data): Booking
    {
        try {
            return DB::transaction(function () use ($user, $data): Booking {
                $screening = Screening::query()->with('movie')->lockForUpdate()->find($data->screeningId);
                $seat = Seat::query()->find($data->seatId);

                if (! $screening || ! $screening->movie->published || $screening->starts_at->isPast()) {
                    throw ValidationException::withMessages(['screening_id' => 'Цей сеанс недоступний для бронювання.']);
                }

                if (! $seat || $seat->hall_id !== $screening->hall_id) {
                    throw ValidationException::withMessages(['seat_id' => 'Місце належить до іншого залу.']);
                }

                $booking = $user->bookings()->create([
                    'screening_id' => $screening->id,
                    'seat_id' => $seat->id,
                    'price_cents' => $screening->price_cents,
                ]);

                SendBookingConfirmation::dispatch($booking->id)->afterCommit();

                return $booking;
            });
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages(['seat_id' => 'Це місце вже заброньовано.']);
        }
    }

    public function details(Booking $booking): Booking
    {
        return $booking->load(['screening.movie', 'seat']);
    }
}
