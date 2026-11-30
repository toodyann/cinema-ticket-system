<?php

namespace App\Http\Controllers\Web;

use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Services\BookingService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class WebBookingController
{
    public function __construct(private readonly BookingService $bookings) {}

    public function store(StoreBookingRequest $request): RedirectResponse
    {
        $booking = $this->bookings->reserve($request->user(), $request->booking());

        return redirect()->route('bookings.show', $booking);
    }

    public function show(Booking $booking): View
    {
        Gate::authorize('view', $booking);

        return view('bookings.show', ['booking' => $this->bookings->details($booking)]);
    }
}
