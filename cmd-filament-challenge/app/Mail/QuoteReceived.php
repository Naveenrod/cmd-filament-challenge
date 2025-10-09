<?php

namespace App\Mail;

use App\Models\Quote;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class QuoteReceived extends Mailable
{
    use Queueable, SerializesModels;

    // Pass quote data to the mail
    public function __construct(public Quote $quote)
    {
    }

    // Email subject and sender
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Quote Request Received',
        );
    }

    // Email content/view
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.quotes.received',
        );
    }

    // Attachments (if needed)
    public function attachments(): array
    {
        return [];
    }
}