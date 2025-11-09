<?php

namespace App\Mail;

use App\Models\Payment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;

class PaymentConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public $payment;

    public function __construct(Payment $payment)
    {
        $this->payment = $payment;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->payment->user->language === 'fr' 
                ? 'Confirmation de paiement - ' . $this->payment->transaction_id 
                : 'Payment Confirmation - ' . $this->payment->transaction_id,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: $this->payment->user->language === 'fr' 
                ? 'emails.payment-confirmation-fr' 
                : 'emails.payment-confirmation-en',
        );
    }

    public function attachments(): array
    {
        if ($this->payment->receipt_path) {
            return [
                Attachment::fromPath(storage_path('app/public/' . $this->payment->receipt_path))
                    ->as('receipt.pdf')
                    ->withMime('application/pdf'),
            ];
        }

        return [];
    }
}
