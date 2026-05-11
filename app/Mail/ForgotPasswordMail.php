<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ForgotPasswordMail extends Mailable
{
    use Queueable, SerializesModels;

    public $userName;
    public $newPassword;
    public $roleType;

    public function __construct($userName, $newPassword, $roleType)
    {
        $this->userName = $userName;
        $this->newPassword = $newPassword;
        $this->roleType = $roleType;
    }

    public function build()
    {
        return $this->subject('Your New Password for PhotoCorp')
            ->view('emails.forgot_password')
            ->with([
                'userName' => $this->userName,
                'newPassword' => $this->newPassword,
                'roleType' => $this->roleType,
                'loginUrl' => config('app.url') . '/login',
            ]);
    }
}