<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session as CheckoutSession;

class CheckoutController extends Controller
{
    public function processPayment(Request $request, $reference)
    {
        //dd('ok');
        $order = Order::where('reference', $reference)->first();

        if (!$order) {
            return redirect()->route('checkout')->with('error', 'Commande introuvable');
        }

            Stripe::setApiKey(config('services.stripe.secret'));

        try {
            $checkoutSession = CheckoutSession::create([
                'payment_method_types' => ['card'], // Vous pouvez ajouter d'autres types de paiement comme 'ideal', 'apple_pay', etc.
                'line_items' => [[
                    'price_data' => [
                        'currency' => 'usd',
                        'product_data' => [
                            'name' => 'Commande #' . $order->reference,
                        ],
                        'unit_amount' => $order->total_amount * 100, // Montant en centimes
                    ],
                    'quantity' => 1,
                ]],
                'client_reference_id' => $order->reference,
                'mode' => 'payment', // Vous pouvez changer cela à 'subscription' si c'est un abonnement
                'success_url' => route('payment.success') . '?session_id={CHECKOUT_SESSION_ID}', // Redirection après paiement
                'cancel_url' => route('payment.failure'), // Redirection en cas d'échec
            ]);

            // Rediriger l'utilisateur vers la page de paiement Stripe
            return redirect($checkoutSession->url);
        } catch (\Exception $e) {
            return redirect()->route('checkout')->with('error', 'Une erreur est survenue: ' . $e->getMessage());
        }
    }

    public function index($reference)
    {
        // Récupérer la commande avec l'ID passé
        $order = Order::where('reference', $reference)->firstOrFail();

        // Retourner la vue avec les détails de la commande
        return view('client.paiement2', ['order' => $order]);
    }
}
