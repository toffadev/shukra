<?php

namespace App\Livewire\Clients;

use Livewire\Component;
use App\Models\Category;
use App\Models\Product;
use Livewire\Attributes\On;

class CategoryProductSlider extends Component
{
    public $category_id;
    public $products = [];

    public function mount($category_id)
    {
        $this->category_id = $category_id;
        $this->loadProducts();
    }

    public function loadProducts()
    {
        $category = Category::with('products')->find($this->category_id);
        if ($category) {
            //dd($this->products);
            $this->products = $category->products;
        }
    }

    #[On('categoryChanged')]
    public function changeCategory($categoryId)
    {
        $this->category_id = $categoryId;
        $this->loadProducts();
    }

    public function render()
    {
        return view('livewire.clients.category-product-slider');
    }
}
