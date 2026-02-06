<?php

namespace App\Http\Controllers;

use App\Models\Partnership;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index()
    {
        $partnerships = Partnership::latest()->get();
        return view('client.contact', compact('partnerships'));
    }

    public function store(Request $request)
    {
        //dd('bb');
        $validatedData = $request->validate([
            'fullname' => 'required|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|max:500',
        ]);

        // Vérification anti-bot
        if (!empty($request->input('robot_check'))) {
            return redirect()->back()->with(['error' => 'Vous semblez être un robot.']);
        }

        // Configuration des données d'email
        $emailData = [
            'fullname' => $validatedData['fullname'],
            'email' => $validatedData['email'],
            'message' => $validatedData['message'],
            'subject' => $validatedData['subject'] ?? 'Préoccupation',
        ];

        try {
            // Envoi de l'email
            Mail::send('client.contact-template', ['mail_data' => $emailData], function ($message) use ($emailData) {
                $message->to('devincetoffa873@gmail.com')
                    ->from($emailData['email'], $emailData['fullname'])
                    ->subject($emailData['subject']);
            });
            return redirect()->back()->with(['success' => 'Merci de nous avoir contactés. Nous vous répondrons sous peu.']);
        } catch (\Exception $e) {
            return redirect()->back()->with(['error' => 'Une erreur s\'est produite lors de l\'envoi de votre message.']);
        }
    }

}
