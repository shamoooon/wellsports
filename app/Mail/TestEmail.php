<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class TestEmail extends Mailable
{
    public function envelope(): Envelope
    {
        return new Envelope(subject: config('wellsports.brand.name').' — email settings test');
    }

    public function content(): Content
    {
        return new Content(htmlString: '<p style="font-family:Arial,sans-serif">Your email settings are working. This test was sent from the '.e(config('wellsports.brand.name')).' admin panel at '.now()->toDayDateTimeString().'.</p>');
    }
}
