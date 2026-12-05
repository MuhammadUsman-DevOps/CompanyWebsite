<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactFormMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function build()
    {
        $name = trim(($this->data['first_name'] ?? '') . ' ' . ($this->data['last_name'] ?? ''));
        $company = !empty($this->data['company']) ? ' (' . $this->data['company'] . ')' : '';

        // Hitting Reply goes straight to the person who filled in the form.
        return $this->subject('Website enquiry: ' . $name . $company)
            ->replyTo($this->data['email'], $name ?: null)
            ->view('emails.contact-form');
    }
}
