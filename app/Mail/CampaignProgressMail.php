<?php

namespace App\Mail;

use App\Models\CampingUpdate;
use App\Models\Donation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CampaignProgressMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public CampingUpdate $update, public Donation $donation)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Campaign update: '.$this->update->title);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.campaign-progress');
    }
}
