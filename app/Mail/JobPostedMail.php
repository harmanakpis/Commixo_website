<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
class JobPostedMail extends Mailable
{
    public $job;
    public $provider;

    public function __construct($job, $provider)
    {
        $this->job = $job;
        $this->provider = $provider;
    }

    public function build()
    {
        return $this->subject('📢 New Job Available')
            ->view('emails.job-posted');
    }
}