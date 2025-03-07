<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Auth;

class UserMail extends Mailable
{
    use Queueable, SerializesModels;

    public $subject,$body, $start, $end;


    public function __construct($subject, $body, $start, $end)
    {
       
        $this->subject = $subject;
        $this->body = $body;
        $this->start = $start;
        $this->end = $end;
    }

    public function build()
    {
        $user = Auth::user();

        return $this->from($user->email)
                    ->subject($this->subject)
                    ->view('emails.invitation')
                    ->with([
                        'body' => $this->body,
                        'start' => $this->start,                        
                        'end' => $this->end
                    ]);
    }
}
