<?php

namespace App\Livewire\Clients;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Component;
use App\Models\Category;
use App\Models\PromotionalCode;
use Livewire\Attributes\On;
class Header extends Component
{
    public $cartItems = [];
    public $totalAmount = 0;
    public $itemCount = 0;
    public $searchTerm = '';
    public $discountAmount = 0; // To store the discount amount

    public function mount()
    {
        $this->updateCart();
    }

    public function search()
    {
        // Rediriger vers la page shop avec le terme de recherche
        return redirect()->route('shop', ['search' => $this->searchTerm]);
    }

    #[On('add-to-cart')]
    public function addToCart($categoryId, $quantity = 1, $don = null)
    {
        $category = Category::findOrFail($categoryId);
        // Ajout du produit au panier (Stocker dans la session par exemple)
        $cart = session()->get('cart', []);

        if (isset($cart[$categoryId])) {
            $cart[$categoryId]['quantity'] += $quantity;
        } else {
            $cart[$categoryId] = [
                "category_id" => $category->id,
                "name" => $category->name,
                "price" => $category->price,
                "quantity" => $quantity,
                /*"nombre"  => 1,*/
                "photo" => $category->photos->first()->photo ?? null,
                "don" => $don,
            ];
        }
        session()->put('cart', $cart);

        // Mettre à jour les informations du panier
        $this->updateCart();

        // Envoyer une alerte via SweetAlert
        $this->dispatch('cart-updated', [
            'message' => 'Kit ajouté au panier avec succès!',
        ]);
    }

    public function connecter()
    {
        return redirect()->route('login');
    }

    public function inscrire()
    {
        return redirect()->route('register');
    }

    #[On('update-header-cart')] // Écoute l'événement
    public function updateHeaderCart($newTotal)
    {
        //dd($newTotal);
        $this->totalAmount = $newTotal; // Mets à jour le montant total
        //$this->updateCart();
    }

    #[On('cart-updated')]
    public function handleCartUpdated()
    {
        $this->updateCart(); // Met à jour les informations du panier dans l'icône
    }


    public function updateCart()
    {
        $cart = session()->get('cart', []);
        $this->cartItems = $cart;
        $this->itemCount = array_sum(array_column($cart, 'quantity'));
        $this->totalAmount = array_sum(array_map(function($item) {
            return $item['price'] * $item['quantity'];
        }, $cart));

        // Vérifier si un coupon a été appliqué et récupérer la réduction
        $discountAmount = session()->get('discount_amount', 0);
        if ($discountAmount) {
            $this->totalAmount -= $discountAmount; // Appliquer la réduction
            $this->discountAmount = $discountAmount;
            //$this->mount();
        }
    }

    public function render()
    {
        /*session()->forget('discounted_total');
        session()->forget('applied_coupon');*/
        return view('livewire.clients.header');
    }
}
