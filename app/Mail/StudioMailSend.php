<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class StudioMailSend extends Mailable
{
    use Queueable, SerializesModels;

    public $company;
    public $plainPassword;

    public function __construct($company, $plainPassword)
    {
        $this->company = $company;
        $this->plainPassword = $plainPassword;
    }

    public function build()
    {

        return $this->subject('Your Company Account Has Been Created')
            ->view('emails.studio_mail_send')
            ->with([
                'company' => $this->company,
                'plainPassword' => $this->plainPassword,
                // 'loginUrl' => url('http://localhost//LaravelPhotoCorpApiMainWeb/api/login') 
                'loginUrl'      => config('app.url'),
            ]);
    }
}
