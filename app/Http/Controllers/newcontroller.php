<?php

namespace App\Http\Controllers;

use App\Mail\welcomemail;
use Illuminate\Support\Facades\Mail;

class newcontroller extends Controller
{
    public function sendBtn()
    {
        return view('send_email');
    }

    public function sendMail()
    {
        Mail::to('pugmugesh@gmail.com')->send(new welcomemail);

        return 'Mail sent successfully';
    }
}
