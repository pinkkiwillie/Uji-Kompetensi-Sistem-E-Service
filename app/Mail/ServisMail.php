<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class ServisMail extends Mailable
{
    public $servis;

    public function __construct($servis)
    {
        $this->servis = $servis;
    }

    public function build()
    {
        return $this->subject('Data Servis')->view('email.servis');
    }
}