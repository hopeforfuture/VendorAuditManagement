<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PasswordResetMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;
    public $name;
    public $url;

    /**
     * Create a new message instance.
     */
    public function __construct($name, $url)
    {
        $this->name = $name;
        $this->url  = $url;
    }

    /**
     * Get the message envelope.
     */
    public function build()
    {
        return $this->subject('Password reset email!')
                    ->markdown('emails.password-reset')
                    ->with([
                        'name' => $this->name,
                        'url'  => $this->url
                        ]);
                    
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
