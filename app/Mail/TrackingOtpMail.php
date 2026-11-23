<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

final class TrackingOtpMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    public function __construct(
        public readonly string $code,
        public readonly string $reference,
        public readonly string $mailLocale = 'ar',
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __('messages.track.otp_mail_subject', [], $this->mailLocale),
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.tracking-otp');
    }
}
