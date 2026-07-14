<?php

namespace App\Http\Controllers;

use App\Mail\welcomemail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
class newcontroller extends Controller
{
    public function sendBtn(){
        return view('send_email');
    }
    public function sendMail(){
        Mail::to("pugmugesh@gmail.com")->send((new WelcomeMail())->from('support@example.com', 'Support Team')
    );
        return "Mail Send Succesfully";
    }

}
