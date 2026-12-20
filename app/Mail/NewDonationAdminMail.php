<?php

namespace App\Mail;

use App\Models\Donation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewDonationAdminMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Donation $donation)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'New donation awaiting confirmation – Rp '.number_format($this->donation->amount, 0, ',', '.'));
    }

    public function content(): Content
    {
        return new Content(view: 'emails.new-donation-admin');
    }
}
