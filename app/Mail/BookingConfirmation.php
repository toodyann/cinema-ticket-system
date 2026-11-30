<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class BookingConfirmation extends Mailable
{
    public function __construct(public readonly Booking $booking) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Підтвердження бронювання №'.$this->booking->id);
    }

    public function content(): Content
    {
        return new Content(text: 'mail.booking-confirmation');
    }
}
