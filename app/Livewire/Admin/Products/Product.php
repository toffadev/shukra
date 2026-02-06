<?php

namespace App\Livewire\Admin\Products;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\On;
use App\Models\Product as ProductModel;  // Utilisez un alias pour éviter la confusion avec le nom de la classe


class Product extends Component
{
    use WithFileUploads;
    use WithPagination;


    public $productId = null;
    public $name = '';
    public $numero;
    public $autre = '';
    public $description = '';
    public $image; // Pour gérer l'image du produit
    public $categoryId; // Nouvelle propriété pour la catégorie sélectionnée
    public $search = '';
    public $perPage = 3;

    //Pour gérer le filtrage en fonction de la catégorie, j'ajoute :
    public function mount()
    {
        // Initialiser categoryId si nécessaire
        $this->categoryId = request()->get('category', null);
    }

    #[On('delete')]
    public function delete($id){
        try {
            $product = ProductModel::findOrFail($id);
            //dd($product);
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $product->delete();
            $this->resetPage();
            //$this->products = ProductModel::all();
            //return $this->redirectRoute('products', navigate: true);
            session()->flash('message', 'Produit supprimé avec succès.');
        }catch (\Exception $e){
            dd($e);
        }
    }
    // Pour gérer le filtrage en fontion de produit
    /*public function render()
    {
        $products = ProductModel::where('name', 'like', '%' . $this->search . '%')
            ->paginate($this->perPage);
        return view('livewire.admin.products.product', [
            'products' => $products,
        ]);
    }*/
    // Pour gérer le filtrage en fontion de catégorie
    public function render()
    {
        $query = ProductModel::query();

        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%');
        }

        if ($this->categoryId) {
            $query->where('category_id', $this->categoryId);
        }

        $products = $query->paginate($this->perPage);

        $categories = Category::all(); // Pour l'affichage des catégories dans la vue

        return view('livewire.admin.products.product', [
            'products' => $products,
            'categories' => $categories,
        ]);
    }

}
