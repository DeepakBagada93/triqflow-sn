<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class OrderSubmittedMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    public function __construct(
        public Order $order,
        public ?string $confirmationUrl = null,
    ) {}

    public function envelope(): Envelope
    {
        $subject = $this->order->isPaid()
            ? 'Your TriqFlow download is ready — '.$this->order->order_number
            : 'TriqFlow order '.$this->order->order_number.' received';

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.order-submitted',
        );
    }

    /**
     * Attach the skill/workflow ZIP directly when the order is unlocked (e.g. free packs).
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        if (! $this->order->isPaid()) {
            return [];
        }

        $attachments = [];

        foreach ($this->order->items as $item) {
            $listing = $item->listing;
            if ($listing && $listing->hasFile() && Storage::disk('private')->exists($listing->file_path)) {
                $attachments[] = Attachment::fromStorageDisk('private', $listing->file_path)
                    ->as(basename($listing->file_path))
                    ->withMime('application/zip');
            }
        }

        return $attachments;
    }
}
