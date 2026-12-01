<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PasswordReset extends Mailable
{
    use Queueable, SerializesModels;

    public $token;
    public $email;
    public $accountType;

    public function __construct($token, $email, $accountType)
    {
        $this->token = $token;
        $this->email = $email;
        $this->accountType = $accountType;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Reset Password - Wisma Kita',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.password-reset',
        );
    }
}