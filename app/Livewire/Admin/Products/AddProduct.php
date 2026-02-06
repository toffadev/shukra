<?php

namespace App\Livewire\Admin\Products;

use Livewire\Component;
use App\Models\Product;
use App\Models\Category;// Utilisation du modèle Product
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class AddProduct extends Component
{
    use WithFileUploads;
    public $productId = null;
    public $name = '';
    public $numero;
    public $autre = '';
    public $description = '';
    public $image; // Pour gérer l'image du produit
    public $categoryId;
    public $categories = [];
    public $product;
    public $existingImage;

    protected $rules = [
        'name' => 'required|string|max:255',
        'numero' => 'nullable|integer',
        'autre' => 'nullable|string',
        'description' => 'required|string',
        'image' => 'required|image|max:10240' // Max 10MB pour l'image
    ];

    protected function getValidationRules()
    {
        // Règles de validation conditionnelles
        return [
            'name' => 'required|string|max:255',
            'numero' => 'nullable|integer',
            'autre' => 'nullable|string',
            'description' => 'required|string',
            'image' => $this->productId ? 'nullable|image|mimes:jpg,jpeg,png|max:2048' : 'required|image|mimes:jpg,jpeg,png|max:2048',

        ];
    }

    public function mount($id = null)
    {
        $this->categories = Category::all();
        if ($id) {
            $this->productId = $id;
            $product = Product::findOrFail($id);
            $this->name = $product->name;
            $this->numero = $product->numero;
            $this->autre = $product->autre;
            $this->existingImage = $product->image;
            $this->description = $product->description;
            $this->categoryId = $product->category_id;
        }
    }

    public function save()
    {
        //$this->validate();
        $this->validate($this->getValidationRules());

        try {
            if ($this->productId) {
                $product = Product::findOrFail($this->productId);
                $product->update([
                    'name' => $this->name,
                    'numero' => $this->numero,
                    'autre' => $this->autre,
                    'description' => $this->description,
                    'category_id' => $this->categoryId,
                    'image' => $this->image ? $this->image->store('products', 'public') : $product->image
                ]);
            } else {
                $product = Product::create([
                    'name' => $this->name,
                    'numero' => $this->numero,
                    'autre' => $this->autre,
                    'description' => $this->description,
                    'category_id' => $this->categoryId,
                    'image' => $this->image ? $this->image->store('products', 'public') : null
                ]);
            }
        } catch (\Exception $e) {
            dd($e);
        }

        $this->resetForm();
        return $this->redirectRoute('products'); // Redirection après l'ajout ou la mise à jour
    }

    public function resetForm()
    {
        $this->productId = null;
        $this->name = '';
        $this->numero = null;
        $this->autre = '';
        $this->description = '';
        $this->image = null;
        $this->categoryId = null;
    }

    public function render()
    {
        return view('livewire.admin.products.add-product');
    }
}
