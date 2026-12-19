<?php

namespace App\Http\Controllers;
use App\Entity\Mailbox;
use Illuminate\Http\Request;

class MailController extends Controller
{
    
    public function index()
    {
        
        $email = Mailbox::where('sent_status', 0)->get();
        foreach($email as $data)
        {
            $details = [
                
                'title' => $data->subject,
                'subject' => $data->subject,
                'body' => $data->body_email
                
            ];

            \Mail::to($data->destination_email)->send(new \App\Mail\SendEmailNotification($details));
            
            $sentEmail = Mailbox::where("id", $data->id)->first();
            $sentEmail->sent_status = 1;
            $sentEmail->save();
        } 
	}
     
}