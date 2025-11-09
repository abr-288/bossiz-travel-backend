<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class WelcomeEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;

    public function __construct(User $user)
    {
        $this->user = $user;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->user->language === 'fr' 
                ? 'Bienvenue chez Bossiz Travel' 
                : 'Welcome to Bossiz Travel',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: $this->user->language === 'fr' 
                ? 'emails.welcome-fr' 
                : 'emails.welcome-en',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
