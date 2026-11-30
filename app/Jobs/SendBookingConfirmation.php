<?php

namespace App\Jobs;

use App\Mail\BookingConfirmation;
use App\Models\Booking;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendBookingConfirmation implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $backoff = 30;

    public function __construct(public readonly int $bookingId)
    {
        $this->onQueue('notifications');
    }

    public function handle(): void
    {
        $booking = Booking::query()->with(['user', 'screening.movie', 'seat'])->find($this->bookingId);

        if ($booking) {
            Mail::to($booking->user->email)->send(new BookingConfirmation($booking));
        }
    }
}
