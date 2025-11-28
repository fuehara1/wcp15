<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class EmailCron extends Mailable
{
    use Queueable, SerializesModels;
    public $request;
    public $email;
    public $subject;

    public function __construct($request,$email)
    {
        $this->request  = $request;
        $this->email    = $email;
        $this->subject  = $request->subject;
    }

    public function build()
    {
        return $this->view('emails.sendcron')
            ->with([
                'mensaje' => 'Mensaje CRON'
            ])
            ->from(env('MAIL_NO_REPLY'));
    }
}
