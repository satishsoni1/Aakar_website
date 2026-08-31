<?php

namespace App\Mail;

use App\Models\ContactEnquiry;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactEnquiryMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public ContactEnquiry $enquiry)
    {
    }

    public function build(): self
    {
        return $this
            ->subject('New enquiry — '.$this->enquiry->fullName())
            ->replyTo($this->enquiry->email, $this->enquiry->fullName())
            ->view('emails.contact-enquiry', ['e' => $this->enquiry]);
    }
}
