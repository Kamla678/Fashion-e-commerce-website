<?php
namespace App\Mail;

use App\Models\Order;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\{Content, Envelope};

class OrderPlaced extends Mailable
{
    public function __construct(public Order $order)
    {
        $this->locale($order->locale ?: 'en'); // email is written in the language the customer ordered in
    }

    public function envelope(): Envelope { return new Envelope(subject: __('Your Maison Rosé order #:id', ['id' => $this->order->id])); }

    public function content(): Content { return new Content(view: 'emails.order-placed'); }
}
