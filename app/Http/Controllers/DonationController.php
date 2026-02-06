<?php

namespace App\Http\Controllers;

use App\Http\Requests\DonationRequest;
use App\Models\Donation;
use App\Models\Partnership;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session as CheckoutSession;

class DonationController extends Controller
{
    public function index()
    {
        // Récupération des partenariats, si nécessaire
        $partnerships = Partnership::latest()->get();

        // Récupération des dons récents pour le carrousel
        $recentDonations = Donation::latest()->take(10)->with('user')->get(); // Prend les 10 derniers dons
        //dd($recentDonations);
            // Objectif de collecte de fonds (modifiable si nécessaire)
        $fundingGoal = 5000; // Exemple : objectif de 5000€
        return view('client.donation', compact('partnerships', 'recentDonations', 'fundingGoal'));
    }


    public function store(DonationRequest $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Veuillez vous connecter pour faire un don.');
        }

        $reference = uniqid();
        // Les données sont automatiquement validées à ce stade
        $donation = Donation::create([
            /*'user_id' => auth()->check() ? auth()->id() : null,*/ // Mettre null si l'utilisateur n'est pas connecté
            'user_id' => auth()->id(),
            'type' => 'financial', // On enregistre un don financier
            'amount' => $request->input('amount'),
            //'anonymous' => auth()->check() ? true : false,
            /*'anonymous' => $request->input('anonymous') == 'on',*/ // Vérifiez si le donateur a choisi de rester anonyme
            'anonymous' => false,
            'message' => $request->input('message'),
            'status' => 'pending',
            'reference' => $reference
        ]);

        return redirect()->route('donation.payment', ['reference' => $donation->reference]);
    }

    public function payment($reference)
    {
        // Récupérer le don à partir de son ID
        $donation = Donation::where('reference', $reference)->first();

        Stripe::setApiKey(config('services.stripe.secret'));

        try {

            // Créer une session de paiement Stripe
            $checkoutSession = CheckoutSession::create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => 'eur',
                        'product_data' => [
                            'name' => 'Don pour une cause',
                        ],
                        'unit_amount' => $donation->amount * 100, // Montant en centimes
                    ],
                    'quantity' => 1,
                ]],
                'client_reference_id' => $donation->reference,
                'mode' => 'payment',
                'success_url' => route('donation.success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('payment.failure'),
            ]);

            // Rediriger l'utilisateur vers la page de paiement Stripe
            return redirect($checkoutSession->url);
        } catch (\Exception $e) {
            dd($e);
            return redirect()->route('donation.page')->with('error', 'Erreur lors de la création du paiement : ' . $e->getMessage());
        }
    }

    public function success(Request $request)
    {
        $session_id = $request->query('session_id');
        if (!$session_id) {
            return redirect()->route('donation.page')->with('error', 'Session Stripe introuvable');
        }

        Stripe::setApiKey(config('services.stripe.secret'));

        try {
            $session = CheckoutSession::retrieve($session_id);

            if ($session->payment_status == 'paid') {
                // Le paiement a réussi
                $donation = Donation::where('reference', $session->client_reference_id)->first();
                if ($donation) {
                    $donation->status = 'completed';
                    $donation->save();
                    $partnerships = Partnership::latest()->get();
                    return view('client.success_don', compact('partnerships'))->with('donation', $donation);
                }
            } else {
                return redirect()->route('donation.page')->with('error', 'Paiement non réussi');
            }
        } catch (\Exception $e) {
            return redirect()->route('donation.page')->with('error', 'Erreur lors de la récupération de la session Stripe: ' . $e->getMessage());
        }
    }
}
