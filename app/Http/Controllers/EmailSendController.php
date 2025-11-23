<?php

namespace App\Http\Controllers;

use App\Mail\DhakaCloudMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class EmailSendController extends Controller
{
    public function MailSend(Request $request){
        try {
            $fullname = $request->fullname;
            $lastname = $request->lastname;
            $email = $request->email;
            $subject = $request->subject;
            $message = $request->message;



            Mail::to('sales@ocloud.cloud')->send(new DhakaCloudMail($fullname,$lastname,$email,$subject,$message));
        } catch(Exception $e) {
            return $e->getMessage();
        }
    }
}
