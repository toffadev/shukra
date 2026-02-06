<?php

namespace App\Livewire\Clients;

use App\Models\Category;
use Livewire\Component;
use Livewire\Attributes\On;

class CategoryProducts extends Component
{
    public $categoryId; // ID de la catégorie actuellement sélectionnée
    public $products = [];

    /*public function mount($categoryId= null)
    {
        if ($categoryId) {
            $this->categoryId = $categoryId;
            $this->loadProducts($categoryId);
        }
    }*/

    // Quand la catégorie change, on recharge les produits associés
    #[On('loadProducts')]
    public function loadProducts($categoryId)
    {
        //dd($categoryId);
        $this->categoryId = $categoryId;

        //$this->products = Category::find($categoryId)->products()->get();
        if ($this->categoryId) {
            $this->products = Category::find($this->categoryId)->products()->take(3)->get();
        }
    }

    #[On('categoryChanged')]
    public function changeCategory($categoryId)
    {
        $this->category_id = $categoryId;
        $this->loadProducts($categoryId);
    }

    public function render()
    {
        return view('livewire.clients.category-products', [
            'products' => $this->products,
        ]);
    }
}
