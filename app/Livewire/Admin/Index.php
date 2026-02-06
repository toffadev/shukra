<?php

namespace App\Livewire\Admin;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Condition;
use App\Models\Donation;
use App\Models\Faq;
use App\Models\Gallery;
use App\Models\Order;
use App\Models\Partnership;
use App\Models\Payment;
use App\Models\Product;
use App\Models\PromotionalCode;
use App\Models\Testimonial;
use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\On;

class Index extends Component
{
    public $search = '';

    protected $listeners = ['searchUpdated'];

    #[On('search-updated')]
    public function handleSearchUpdated($search)
    {
        $this->search = $search;
    }

    /*public function mount()
    {
        $this->search = request()->query('search', '');
    }*/

    public function render()
    {
        /*$allCards = [
            [
                'title' => 'Kit',
                'image' => 'https://mdbcdn.b-cdn.net/img/new/standard/city/044.webp',
                'alt' => 'Skyscrapers',
                'route_list' => 'category',
                'route_add' => 'addcategory',
            ],
            [
                'title' => 'Produit',
                'image' => 'https://mdbcdn.b-cdn.net/img/new/standard/city/043.webp',
                'alt' => 'Los Angeles Skyscrapers',
                'route_list' => 'products',
                'route_add' => 'addproduct',
            ],
            [
                'title' => 'Commande',
                'image' => 'https://mdbcdn.b-cdn.net/img/new/standard/city/042.webp',
                'alt' => 'Palm Springs Road',
                'route_list' => 'orders',
                'route_add' => null,
            ],
            [
                'title' => 'Transaction',
                'image' => 'https://mdbcdn.b-cdn.net/img/new/standard/city/043.webp',
                'alt' => 'Palm Springs Road',
                'route_list' => 'payments',
                'route_add' => null,
            ],
            [
                'title' => 'Utilisateurs',
                'image' => 'https://mdbcdn.b-cdn.net/img/new/standard/city/044.webp',
                'alt' => 'Skyscrapers',
                'route_list' => 'users',
                'route_add' => null,
            ],
            // Nouvelles cartes ajoutées
            [
                'title' => 'Donation',
                'image' => 'https://mdbcdn.b-cdn.net/img/new/standard/city/044.webp',
                'alt' => 'Skyscrapers',
                'route_list' => 'donations',
                'route_add' => null,
            ],
            [
                'title' => 'Article',
                'image' => 'https://mdbcdn.b-cdn.net/img/new/standard/city/043.webp',
                'alt' => 'Los Angeles Skyscrapers',
                'route_list' => 'blogs',
                'route_add' => 'addblog',
            ],
            [
                'title' => 'Témoignage',
                'image' => 'https://mdbcdn.b-cdn.net/img/new/standard/city/042.webp',
                'alt' => 'Palm Springs Road',
                'route_list' => 'testimonials',
                'route_add' => 'addtestimonial',
            ],
            [
                'title' => 'Partenaire',
                'image' => 'https://mdbcdn.b-cdn.net/img/new/standard/city/044.webp',
                'alt' => 'Skyscrapers',
                'route_list' => 'partnerships',
                'route_add' => 'addpartnership',
            ],
            [
                'title' => 'Gallérie',
                'image' => 'https://mdbcdn.b-cdn.net/img/new/standard/city/043.webp',
                'alt' => 'Los Angeles Skyscrapers',
                'route_list' => 'galleries',
                'route_add' => 'addgallery',
            ],
            [
                'title' => 'Promotions',
                'image' => 'https://mdbcdn.b-cdn.net/img/new/standard/city/044.webp',
                'alt' => 'Code promotion',
                'route_list' => 'promotions',
                'route_add' => 'addpromotion',
            ],
        ];*/

        $allCards = [
            [
                'title' => 'Kit',
                'count' => Category::count(),
                'route_list' => 'category',
                'icon' => 'bi-tools', // Icône pour Kit
            ],
            [
                'title' => 'Produit',
                'count' => Product::count(),
                'route_list' => 'products',
                'icon' => 'bi-box-seam', // Icône pour Produit
            ],
            [
                'title' => 'Commande',
                'count' => Order::count(),
                'route_list' => 'orders',
                'icon' => 'bi-clipboard-check', // Icône pour Commande
            ],
            [
                'title' => 'Transaction',
                'count' => Payment::count(),
                'route_list' => 'payments',
                'icon' => 'bi-cash-coin', // Icône pour Transaction
            ],
            [
                'title' => 'Utilisateurs',
                'count' => User::count(),
                'route_list' => 'users',
                'icon' => 'bi-people', // Icône pour Utilisateurs
            ],
            [
                'title' => 'Donation',
                'count' => Donation::count(),
                'route_list' => 'donations',
                'icon' => 'bi-gift', // Icône pour Donation
            ],
            [
                'title' => 'Article',
                'count' => Blog::count(),
                'route_list' => 'blogs',
                'icon' => 'bi-file-earmark-text', // Icône pour Article
            ],
            [
                'title' => 'Témoignage',
                'count' => Testimonial::count(),
                'route_list' => 'testimonials',
                'icon' => 'bi-chat-quote', // Icône pour Témoignage
            ],
            [
                'title' => 'Partenaire',
                'count' => Partnership::count(),
                'route_list' => 'partnerships',
                'icon' => 'bi-people', // Icône pour Partenaire
            ],
            [
                'title' => 'Gallérie',
                'count' => Gallery::count(),
                'route_list' => 'galleries',
                'icon' => 'bi-images', // Icône pour Gallérie
            ],
            [
                'title' => 'Promotions',
                'count' => PromotionalCode::count(),
                'route_list' => 'promotions',
                'icon' => 'bi-tag', // Icône pour Promotions
            ],
            [
                'title' => 'Faqs',
                'count' => Faq::count(),
                'route_list' => 'faqs',
                'icon' => 'bi-question-circle', // Icône pour FAQs
            ],
            [
                'title' => 'Conditions',
                'count' => Condition::count(),
                'route_list' => 'conditions',
                'icon' => 'bi-question-circle', // Icône pour FAQs
            ],
        ];

        $filteredCards = array_filter($allCards, function ($card) {
            return stripos($card['title'], $this->search) !== false;
        });

        return view('livewire.admin.index', [
            'cards' => $filteredCards,
        ]);
    }

}
