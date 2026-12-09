<?php
namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\{Content, Envelope};

class NewsletterWelcome extends Mailable
{
    public function __construct() { $this->locale(app()->getLocale()); }

    public function envelope(): Envelope { return new Envelope(subject: __('Welcome to Maison Rosé — your 10% code')); }

    public function content(): Content { return new Content(view: 'emails.newsletter'); }
}
