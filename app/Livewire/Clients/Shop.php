<?php

namespace App\Livewire\Clients;

use App\Models\Category;
use App\Models\Partnership;
use App\Models\Product as ProductModel;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;

class Shop extends Component
{
    use WithPagination;
    use WithFileUploads;
    public $productId = null;
    public $name = '';
    public $numero;
    public $autre = '';
    public $description = '';
    public $image; // Pour gérer l'image du produit
    public $categoryId; // Nouvelle propriété pour la catégorie sélectionnée
    public $search = '';
    public $sortColumn = 'created_at';
    public $sortDirection = 'desc';
    public $perPage = 10; // Pagination par défaut
    protected $validSortColumns = ['created_at', 'price'];

    public function mount()
    {
        $this->categoryId = request()->get('category', null);
    }

    public function render()
    {
        if (!in_array($this->sortColumn, $this->validSortColumns)) {
            $this->sortColumn = 'created_at'; // Valeur par défaut
        }
        if (!in_array($this->sortDirection, ['asc', 'desc'])) {
            $this->sortDirection = 'desc';
        }

        $query = ProductModel::query();
        // Filtrer par recherche
        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%');
        }

        $query2 = Category::query();
        if ($this->search) {
            $query2->where('name', 'like', '%' . $this->search . '%');
        }

        $products = $query->get();

        //$categories = Category::orderBy($this->sortColumn, $this->sortDirection)->paginate($this->perPage);
        $categories = $query2->orderBy($this->sortColumn, $this->sortDirection)
            ->paginate($this->perPage);

        $partnerships = Partnership::latest()->get();
        return view('livewire.clients.shop', [
            'products' => $products,
            'categories' => $categories,
            'partnerships' => $partnerships,
        ])->layout('composants.layouts.app_livewire');
    }
}
