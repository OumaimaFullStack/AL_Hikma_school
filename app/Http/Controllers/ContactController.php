<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index()
    {
        return view('components.contact');
    }

    public function send(Request $request)
    {
        $request->validate([
            'nom'=>'required|max:255',
            'email' => 'required|email',
            'message' => 'required|min:10',
        ]);
        Mail::raw($request->message, function ($mail) use ($request) {
            $mail->to('oumaimamaghfour2004@gmail.com')
                 ->subject('Nouveau message de contact')
                 ->replyTo($request->email);
        });

        return back()->with('success', 'Message envoyé avec succès !');
    }
}
