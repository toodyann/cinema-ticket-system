<?php

namespace App\Http\Requests;

use App\DTOs\BookingData;
use App\Models\Booking;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('create', Booking::class);
    }

    public function rules(): array
    {
        return [
            'screening_id' => ['required', 'integer', 'exists:screenings,id'],
            'seat_id' => ['required', 'integer', 'exists:seats,id'],
        ];
    }

    public function booking(): BookingData
    {
        return new BookingData($this->integer('screening_id'), $this->integer('seat_id'));
    }
}
