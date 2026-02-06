<?php

namespace App\Livewire\Clients;

use App\Models\Donation;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;
use Stripe\Stripe;
use Stripe\PaymentIntent;
use Illuminate\Support\Str;

class Checkout extends Component
{
    public $first_name, $phone_number, $address1, $address2, $city, $state, $postal_code, $phone_country, $paysindicatif, $indicatif, $message;
    public $pays;
    public $acceptTerms = false;
    public $paymentMethod = 'stripe';
    public $cartItems = [];
    public $totalAmount = 0;
    public $appliedCoupon = null; // Ajout pour le coupon appliqué
    public $discountAmount = 0;

    // Charger les informations de l'utilisateur s'il est connecté
    public function mount()
    {
        if (Auth::check()) {
            $user = Auth::user();
            $this->first_name = $user->name;
            $this->email = $user->email;
        }
        $this->cartItems = session()->get('cart', []);
        // Vérifie si un total réduit existe dans la session
        $this->totalAmount = session()->get('discounted_total', $this->calculateTotal());
        $this->appliedCoupon = session()->get('applied_coupon', null);
        $this->discountAmount = session()->get('discount_amount', 0);
        $this->updateCart();

        if (session()->has('checkout_data')) {
            $checkoutData = session()->get('checkout_data');

            // Récupère les données du formulaire depuis la session
            $this->first_name = $checkoutData['first_name'];
            $this->address1 = $checkoutData['address1'];
            $this->address2 = $checkoutData['address2'];
            $this->city = $checkoutData['city'];
            $this->state = $checkoutData['state'];
            $this->postal_code = $checkoutData['postal_code'];
            $this->pays = $checkoutData['pays'];
            $this->phone_number = $checkoutData['phone_number'];
            $this->message = $checkoutData['message'];
            $this->cartItems = $checkoutData['cartItems'];
            session()->forget('checkout_data');  // Efface les données après les avoir restaurées
        }
    }

    #[On('pageReloaded')]
    public function initIntlTelInput()
    {
        $this->dispatch('load-intl-tel-input');
    }


    /*#[On('phoneCountryChanged')]
    public function updatePhoneCountry(array $data)
    {
        // Vérifie si la clé 'country' existe dans les données
        if (isset($data['country'])) {
            $this->phone_country = $data['country'];
        } else {
            $this->phone_country = null; // Si aucun indicatif n'est reçu
        }
    }*/

    #[On('country-selected')]
    public function updateCountry($pays, $indicatif)
    {
        $this->paysindicatif = $pays;
        $this->indicatif = $indicatif;
    }

    public function updateCart()
    {
        $this->totalAmount = array_sum(array_map(function($item) {
            return $item['price'] * $item['quantity'];
        }, $this->cartItems));
        // Si un coupon est appliqué, on prend en compte la réduction
        if ($this->appliedCoupon && $this->discountAmount > 0) {
            $this->totalAmount = session()->get('discounted_total', $this->totalAmount);
        }
    }
    // Validation des données
    protected $rules = [
        'acceptTerms' => 'accepted',
        'first_name' => 'required',
        'phone_number' => 'required',
        'address1' => 'required',
        'address2' => 'required',
        'city' => 'required',
        'state' => 'required',
        'postal_code' => 'required',
        /*'paymentMethod' => 'required'*/
    ];
    protected $messages = [
        'first_name.required' => 'Le prénom est requis.',
        'phone_number.required' => 'Le numéro de téléphone est requis.',
        'address1.required' => 'L’adresse ligne 1 est requise.',
        'address2.required' => 'L’adresse ligne 2 est requise.',
        'city.required' => 'La ville est requise.',
        'state.required' => 'L’état est requis.',
        'postal_code.required' => 'Le code postal est requis.',
        /*'paymentMethod.required' => 'Le mode de paiement est requis.',*/
        'acceptTerms.accepted' => 'Vous devez accepter les termes et conditions.'
    ];

    /*#[On('checkout-submit')]
    public function handleCheckoutSubmit( $data)
    {
        dd($data);
        // Map form data to Livewire properties
        $this->first_name = $formData['first_name'] ?? null;
        $this->phone_number = $formData['phone_number'] ?? null;
        $this->address1 = $formData['address1'] ?? null;
        $this->address2 = $formData['address2'] ?? null;
        $this->pays = $formData['pays'] ?? null;
        $this->city = $formData['city'] ?? null;
        $this->state = $formData['state'] ?? null;
        $this->postal_code = $formData['postal_code'] ?? null;
        $this->acceptTerms = $formData['acceptTerms'] ?? false;

        // Vous pouvez valider et traiter les données ici
        $this->placeOrder();
    }*/

    public function placeOrder()
    {
        /*dd([
            'paysindicatif' => $this->paysindicatif,
            'indicatif' => $this->indicatif,
        ]);*/
        $this->phone_number = '+' . $this->indicatif .' '. $this->phone_number;

        //dd($this->validate());

        if (!Auth::check()) {
            //session(['url.intended' => route('checkout')]);
            session([
                'checkout_data' => [
                    'first_name' => $this->first_name,
                    'address1' => $this->address1,
                    'address2' => $this->address2,
                    'city' => $this->city,
                    'state' => $this->state,
                    'postal_code' => $this->postal_code,
                    'pays' => $this->paysindicatif,
                    'phone_number' => $this->phone_number,
                    'message' => $this->message,
                    'cartItems' => $this->cartItems,
                    'discounted_total' => session()->get('discounted_total')
                ]
            ]);
            return redirect()->route('login');
        }

        try {
            $reference = uniqid();
            $totalToCharge = session()->get('discounted_total', $this->calculateTotal());
            $order = Order::create([
                // Champs de la commande
                'user_id' => Auth::id(),
                //'total_amount' => $this->calculateTotal(),
                'total_amount' => $totalToCharge, // Utiliser le montant réduit ici
                'delivery_name' => $this->first_name ,
                'delivery_address1' => $this->address1,
                'delivery_address2' => $this->address2,
                'delivery_city' => $this->city,
                'delivery_state' => $this->state,
                'delivery_postal_code' => $this->postal_code,
                'delivery_country' => $this->paysindicatif,
                'phone_number' => $this->phone_number,
                'status' => 'pending',
                'reference' => $reference,
                'message' => $this->message
            ]);
            foreach ($this->cartItems as $item) {  // Supposons que vous ayez une variable $cartItems avec les éléments du panier
                $order->orderItems()->create([
                    'category_id' => $item['category_id'],  // ID de la catégorie du produit
                    'quantity' => $item['quantity'],        // Quantité commandée
                    'price' => $item['price'],              // Prix du produit
                ]);
                if (isset($item['don'])) {
                    // Create a donation entry if the 'don' flag is set
                   $donation = Donation::create([
                        'user_id' => Auth::id(),  // or null if user can be anonymous
                        'order_id' => $order->id,
                        /*'category_id' => $item['category_id'],*/
                        'type' => 'material',   // Since it's a material donation
                        'amount' => null,       // No amount for material donations
                        'anonymous' => true,    // It's an anonymous donation
                        'reference' => uniqid(),
                    ]);

                }
            }

            session()->forget('discounted_total');
            session()->forget('applied_coupon');
            ///dd('bb');
            return redirect()->to('/create-checkout-session/' . $order->reference);
            //return redirect()->route('payment.page', ['order' => $order->id]);
        } catch (\Exception $e) {
            dd($e);
            session()->flash('error', 'Une erreur est survenue avec le paiement: ' . $e->getMessage());
            return;
        }
    }





    private function calculateTotal()
    {
        return array_sum(array_map(function ($item) {
            return $item['price'] * $item['quantity'];
        }, $this->cartItems));
    }


    public function render()
    {
        $this->dispatch('init-intl-tel-input');
        return view('livewire.clients.checkout', [
            'cartItems' => $this->cartItems,       // Passe les items du panier
            'totalAmount' => $this->totalAmount,   // Passe le montant total
            'appliedCoupon' => $this->appliedCoupon, // Passe le coupon appliqué
            'discountAmount' => $this->discountAmount // Passe le montant de la réduction
        ])->layout('composants.layouts.app_livewire');
    }
}
