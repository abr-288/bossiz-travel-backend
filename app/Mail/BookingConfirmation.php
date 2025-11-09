<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BookingConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public $booking;

    public function __construct(Booking $booking)
    {
        $this->booking = $booking;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->booking->user->language === 'fr' 
                ? 'Confirmation de réservation - ' . $this->booking->booking_reference 
                : 'Booking Confirmation - ' . $this->booking->booking_reference,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: $this->booking->user->language === 'fr' 
                ? 'emails.booking-confirmation-fr' 
                : 'emails.booking-confirmation-en',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
