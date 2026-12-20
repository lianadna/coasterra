<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = ['name', 'email', 'number', 'organization', 'subject', 'message', 'attachments'];

    protected function casts(): array
    {
        return [
            'attachments' => 'array',
        ];
    }

    /**
     * Admin page with the full message, attachments and a Gmail reply button.
     */
    public function getDetailLinkAttribute(): string
    {
        return route('admin.contacts.show', $this);
    }

    /**
     * Gmail compose window pre-filled with a reply to this message.
     */
    public function gmailReplyUrl(): string
    {
        $subject = 'Re: '.($this->subject ?: 'Your message to Coasterra');
        $quoted = collect(preg_split('/\R/', (string) $this->message))->map(fn ($line) => '> '.$line)->implode("\n");
        $body = "Hi {$this->name},\n\n\n\n—\nCoasterra\ncoasterra.co\n\n"
            ."On {$this->created_at?->format('d M Y H:i')}, {$this->name} wrote:\n{$quoted}";

        return 'https://mail.google.com/mail/?'.http_build_query([
            'view' => 'cm',
            'fs' => 1,
            'to' => $this->email,
            'su' => $subject,
            'body' => $body,
        ], '', '&', PHP_QUERY_RFC3986);
    }
}
