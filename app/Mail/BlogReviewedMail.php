<?php

namespace App\Mail;

use App\Models\Blog;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BlogReviewedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Blog $blog)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: ($this->blog->status === 'published' ? 'Your post is live: ' : 'Your post needs changes: ').$this->blog->title);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.blog-reviewed');
    }
}
