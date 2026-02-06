<?php

namespace App\Http\Controllers;

use App\Models\Partnership;
use Illuminate\Http\Request;
use Stripe\Charge;
use Stripe\Exception\ApiErrorException;
use Stripe\Stripe;
use Stripe\PaymentIntent;
use App\Models\Order;
use Illuminate\Support\Facades\Mail;
use Stripe\Checkout\Session as CheckoutSession;

class PaymentController extends Controller
{
    public function index($reference)
    {
        // Récupérer la commande avec l'ID passé
        $order = Order::where('reference', $reference)->firstOrFail();
        // Retourner la vue avec les détails de la commande
        return view('client.paiement', ['order' => $order]);
    }

    public function processPayment2(Request $request, $reference)
    {
        //$order = Order::find($orderId);
        $order = Order::where('reference', $reference)->first();

        if (!$order) {
            return redirect()->route('checkout')->with('error', 'Commande introuvable');
        }

        try {
            $secretKey = config('services.stripe.secret');
            dd($secretKey);
          /* $dd = Stripe::setApiKey(env('STRIPE_SECRET'));
            dd($dd);*/

            $paymentIntent = PaymentIntent::create([
                'amount' => $order->total_amount * 100, // Montant en centimes
                'currency' => 'usd',
                'payment_method' => $request->stripeToken,
                'confirmation_method' => 'automatic',
                'confirm' => true,
            ]);

            // Mise à jour du statut de la commande
            $order->status = 'paid';
            //$order->payment_method = 'card';
            $order->save();
            return redirect()->route('payment.success', ['order' => $order->reference]);

        } catch (\Exception $e) {
            dd('echec');
            return redirect()->route('payment.page', ['reference' => $order->reference])
                ->with('error', 'Erreur lors du paiement : ' . $e->getMessage());
        }
    }

    public function processPayment(Request $request, $reference)
    {
        $order = Order::where('reference', $reference)->first();

        if (!$order) {
            return redirect()->route('checkout')->with('error', 'Commande introuvable');
        }
        $stripeSecret = config('services.stripe.secret');
        Stripe::setApiKey(config('services.stripe.secret'));

        try {
            $paymentIntent = PaymentIntent::create([
                'amount' => $order->total_amount * 100, // Montant en centimes
                'currency' => 'usd',
                'payment_method' => $request->paymentMethodId,
                'confirmation_method' => 'manual',
                'confirm' => true,
                'return_url' => route('payment.return', ['reference' => $order->reference]),
            ]);
            if (isset($paymentIntent->next_action) && isset($paymentIntent->next_action->redirect_to_url)) {
                return redirect($paymentIntent->next_action->redirect_to_url->url);
            } else {
                // Si aucune redirection n'est nécessaire, considérez que le paiement a réussi
                $order->status = 'completed';
                $order->save();
                session()->forget('cart');
                $request->session()->flash('success', 'Payment successful!');
                return redirect()->route('payment.success');
            }
        } catch (ApiErrorException $e) {
            $declineCode = $e->getError()->decline_code;
                // Vérification du code d'erreur spécifique
                if ($declineCode === 'insufficient_funds') {
                    $request->session()->flash('error', 'Paiement refusé : fonds insuffisants. Veuillez vérifier votre solde.');
                } else {
                    $request->session()->flash('error', 'Paiement refusé : ' . $e->getMessage());
                }
            return redirect()->route('payment.failure');
        }
    }

    public function handlePaymentReturn(Request $request, $reference)
    {
        // Récupérer la commande par référence
        $order = Order::where('reference', $reference)->first();

        if (!$order) {
            return redirect()->route('checkout')->with('error', 'Commande introuvable');
        }

        // Récupérer le PaymentIntent à partir de Stripe
        $paymentIntentId = $request->query('payment_intent');
        $paymentIntent = PaymentIntent::retrieve($paymentIntentId);

        // Vérifier si le paiement a réussi
        if ($paymentIntent->status === 'succeeded') {
            // Mettre à jour le statut de la commande
            $order->status = 'completed';
            $order->save();
            session()->forget('cart');
            return redirect()->route('payment.success');
        } else {
            return redirect()->route('payment.failure');
        }
    }

    /*public function success()
    {
        return view('client.success');
    }*/

    public function success(Request $request)
    {
        $session_id = $request->query('session_id');
        if (!$session_id) {
            return redirect()->route('checkout')->with('error', 'Session Stripe introuvable');
        }

        Stripe::setApiKey(config('services.stripe.secret'));

        try {
            $session = CheckoutSession::retrieve($session_id);

            if ($session->payment_status == 'paid') {
                // Le paiement a réussi
                $order = Order::where('reference', $session->client_reference_id)->first();
                if ($order) {
                    $order->status = 'paid';
                    $order->save();

                    session()->forget('cart');
                    session()->forget('discounted_total');
                    session()->forget('applied_coupon');
                    //session()->flush();

                    $emailData = [
                       /* 'fullname' => auth()->user()->name,*/
                        'email' => auth()->user()->email,
                        'subject' => 'Votre commande a été validée avec succès !',
                        'message' => "Nous avons le plaisir de vous informer que votre commande n°{$order->reference} a été validée avec succès. Votre commande est en cours de préparation et sera expédiée sous peu.",
                    ];

                    //dd($emailData);

                    Mail::send('client.thankyou-template', ['mail_data' => $emailData, 'order' => $order], function ($message) use ($emailData) {
                        $message->to($emailData['email'])
                            ->from('support@votresite.com', 'Support Shukrani')
                            ->subject($emailData['subject']);
                    });

                    $partnerships = Partnership::latest()->get();
                    return view('client.success', compact('partnerships'))->with('order', $order);
                }
            } else {
                return redirect()->route('checkout')->with('error', 'Paiement non réussi');
            }
        } catch (\Exception $e) {
            dd($e);
            return redirect()->route('checkout')->with('error', 'Erreur lors de la récupération de la session Stripe: ' . $e->getMessage());
        }
    }

    public function failure()
    {
        $partnerships = Partnership::latest()->get();
        return view('client.failure', compact('partnerships'))->with('error', 'Le paiement a été annulé ou a échoué.');
    }

}
