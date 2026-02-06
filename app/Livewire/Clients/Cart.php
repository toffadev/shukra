<?php

namespace App\Livewire\Clients;

use App\Models\PromotionalCode;
use Livewire\Component;

class Cart extends Component
{
    public $cartItems = [];
    public $totalAmount = 0;
    public $couponCode; // Holds the coupon input
    public $discountAmount = 0; // Holds the discount applied
    public $appliedCoupon = null; // Holds the applied coupon data

    public function mount()
    {
        $this->cartItems = session()->get('cart', []);
        $this->appliedCoupon = session()->get('applied_coupon', null); // Load applied coupon if exists
        $this->updateCart();
    }

    public function navigateToCheckout()
    {
        return redirect()->route('checkout');
    }

    #[On('cart-updated')]
    public function handleCartUpdated()
    {
        $this->updateCart(); // Met à jour l'affichage du panier
    }

    public function updateCart()
    {
        $this->totalAmount = array_sum(array_map(function($item) {
            return $item['price'] * $item['quantity'];
        }, $this->cartItems));

        if ($this->appliedCoupon) {
            if ($this->appliedCoupon->discount_percentage) {
                $this->discountAmount = $this->totalAmount * ($this->appliedCoupon->discount_percentage / 100);
            } elseif ($this->appliedCoupon->discount_amount) {
                $this->discountAmount = $this->appliedCoupon->discount_amount;
            }
            $this->totalAmount -= $this->discountAmount;
        }
        // Stocker le montant du rabais dans la session
        session()->put('discount_amount', $this->discountAmount);
        // Stockage du montant réduit dans la session
        session()->put('discounted_total', $this->totalAmount);
    }

    public function incrementQuantity($categoryId)
    {
        if (isset($this->cartItems[$categoryId])) {
            $this->cartItems[$categoryId]['quantity'] += 1;
            session()->put('cart', $this->cartItems);
            $this->updateCart();
            $this->dispatch('cart-updated', [
                'message' => 'Quantité augmentée avec succès!',
                'action' => 'increment'
            ]);
        }
    }

    public function decrementQuantity($categoryId)
    {
        if (isset($this->cartItems[$categoryId]) && $this->cartItems[$categoryId]['quantity'] > 1) {
            $this->cartItems[$categoryId]['quantity'] -= 1;
            session()->put('cart', $this->cartItems);
            $this->updateCart();
            $this->dispatch('cart-updated', [
                'message' => 'Quantité diminuée avec succès!',
                'action' => 'decrement'
            ]);
        }
    }

    public function removeFromCart($categoryId)
    {
        unset($this->cartItems[$categoryId]);
        session()->put('cart', $this->cartItems);
        $this->updateCart();

        // Envoyer une alerte via SweetAlert
        $this->dispatch('cart-updated', [
            'message' => 'Produit supprimé avec succès!',
            'action' => 'remove'
        ]);
    }

    public function applyCoupon()
    {
        if (empty($this->cartItems)) {
            $this->dispatch('cart-updated', [
                'message' => 'Votre panier est vide. Ajoutez des articles.',
                'action' => 'applyCoupon'
            ]);
            return; // Exit the function
        }

        if (session()->has('applied_coupon')) {
            // Envoyer un message d'erreur indiquant qu'un coupon est déjà appliqué
            $this->dispatch('cart-updated', [
                'message' => 'Un coupon a déjà été appliqué !',
                'action' => 'applyCoupon'
            ]);
            return; // Sortir de la fonction
        }
        // Find and validate the promotional code
        $promoCode = PromotionalCode::where('code', $this->couponCode)
            ->where('expires_at', '>=', now()) // Check if valid
            ->first();

        if ($promoCode) {
            // Apply percentage or fixed amount discount
            if ($promoCode->discount_percentage) {
                $this->discountAmount = $this->totalAmount * ($promoCode->discount_percentage / 100);
            } elseif ($promoCode->discount_amount) {
                $this->discountAmount = $promoCode->discount_amount;
            }

            // Update total amount with the discount applied
            $this->totalAmount -= $this->discountAmount;

            // Stockage du montant réduit dans la session
            session()->put('discounted_total', $this->totalAmount);

            // Store the applied coupon information in session and component
            session()->put('applied_coupon', $promoCode);
            $this->appliedCoupon = $promoCode;
            // Utiliser dispatch pour mettre à jour le composant Header
            //$this->dispatch('update-header-cart', $this->totalAmount);
            $this->updateCart();
            //$this->dispatch('update-header-cart', $this->totalAmount)->to('clients.header');

            //$this->dispatch('update-header-cart', $this->totalAmount)->to('*');

            $this->dispatch('cart-updated', [
                'message' => 'Coupon applied successfully!',
                'action' => 'applyCoupon',
            ]);
           // $this->mount();
        } else {
            // Handle invalid coupon case
            $this->dispatch('cart-updated', [
                'message' => 'Invalid or expired coupon!',
                'action' => 'applyCoupon'
            ]);
        }
    }

    public function render()
    {
       /*session()->forget('discounted_total');
       session()->forget('applied_coupon');*/

        return view('livewire.clients.cart', [
            'cartItems' => $this->cartItems,
            'totalAmount' => $this->totalAmount,
            'discountAmount' => $this->discountAmount,
            'appliedCoupon' => $this->appliedCoupon
        ])->layout('composants.layouts.app_livewire');
    }
}
