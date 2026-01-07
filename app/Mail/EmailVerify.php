<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EmailVerify extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return void
     */

    public $verificationUrl;
    public $user;

    public $model;

    public function __construct($model, $verificationUrl)
    {
        $this->model = $model; // This can be either User or Contributor
        $this->verificationUrl = $verificationUrl;
    }

    public function build()
    {
        return $this->view('emails.user-verify')
            ->with([
                'model' => $this->model, // Send the model (User or Contributor)
                'verificationUrl' => $this->verificationUrl
            ]);
    }


    /**
     * Get the message envelope.
     *
     * @return \Illuminate\Mail\Mailables\Envelope
     */
    public function envelope()
    {
        return new Envelope(
            subject: 'Email Verify',
        );
    }

    /**
     * Get the message content definition.
     *
     * @return \Illuminate\Mail\Mailables\Content
     */
    public function content()
    {
        return new Content(
            view: 'emails.user-verify',
            with: ['verificationUrl' => $this->verificationUrl]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array
     */
    public function attachments()
    {
        return [];
    }
}
