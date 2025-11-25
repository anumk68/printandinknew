<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SendPasswordMail extends Mailable
{
    use Queueable, SerializesModels;

   public $password;
public $username;
public $type;

public function __construct($password, $username, $type = 'register')
{
    $this->password = $password;
    $this->username = $username;
    $this->type = $type;
}
  

     public function build()
    {
        $subject = $this->type === 'reset' 
            ? 'Your Password Has Been Reset' 
            : 'Your Account Credentials';

        return $this->subject($subject)
                    ->view('emails.send-password');
    }
}
