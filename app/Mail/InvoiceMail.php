<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InvoiceMail extends Mailable
{
    use Queueable, SerializesModels;

    public $userName;
    public $invoicePaths;


    /**
     * Create a new message instance.
     */
    public function __construct($userName, $invoicePaths)
    {
        $this->userName = $userName;
        $this->invoicePaths = $invoicePaths;
    }

    public function build()
    {
        $email = $this->subject('Your Driving Lessons Invoices')
            ->view('emails.invoice_summary') 

            // Attach all PDFs
            ->with(['name' => $this->userName]);

        foreach ($this->invoicePaths as $path) {
            $email->attach($path);
        }

        return $email;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Invoice Mail',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.invoice',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
