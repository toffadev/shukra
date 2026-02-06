<?php

namespace App\Livewire\Admin\Categories;

use Livewire\Component;
use App\Models\Category;
use Livewire\WithFileUploads;
use App\Models\Photo;

class AddCategory extends Component
{
    use WithFileUploads;
    public $categoryId = null;
    public $name = '';
    public $numero;
    public $autre = '';
    public $description = '';
    public $short = '';
    public $price;
    public $photos = [];

    protected $rules = [
        'name' => 'required|string|max:255',
        'numero' => 'nullable|integer',
        'autre' => 'nullable|string',
        'description' => 'required|string',
        'short' => 'nullable|string',
        'price' => 'required|numeric|min:0',
        'photos.*' => 'nullable|image|max:10240' // Max 10MB par image
    ];

    public function mount($id = null)
    {
        if ($id) {
            $this->categoryId = $id;
            $category = Category::findOrFail($id);
            $this->name = $category->name;
            $this->numero = $category->numero;
            $this->autre = $category->autre;
            $this->description = $category->description;
            $this->short = $category->short;
            $this->price = $category->price;
        }
    }

    public function save(){
        $this->validate();

        try {
            if ($this->categoryId){
                $category = Category::findOrFail($this->categoryId);
                $category->update([
                    'name' => $this->name,
                    'numero' => $this->numero,
                    'autre' => $this->autre,
                    'description' => $this->description,
                    'short' => $this->short,
                    'price' => $this->price
                ]);
            }else{
                $category = Category::create([
                    'name' => $this->name,
                    'numero' => $this->numero,
                    'autre' => $this->autre,
                    'description' => $this->description,
                    'short' => $this->short,
                    'price' => $this->price
                ]);
                // Gestion des photos
                if (!empty($this->photos)) {
                    foreach ($this->photos as $photo) {
                        $photoPath = $photo->store('photos', 'public'); // Stockage dans le répertoire 'storage/app/public/photos'

                        Photo::create([
                            'photo' => $photoPath,
                            'category_id' => $category->id,
                        ]);
                    }
                }
            }

        }catch (\Exception $e){
            dd($e);
        }

        $this->resetForm();
        return $this->redirectRoute('category', navigate: true);
    }

    public function resetForm()
    {
        $this->categoryId = null;
        $this->name = '';
        $this->numero = null;
        $this->autre = '';
        $this->description = '';
        $this->short = '';
        $this->price = null;
        $this->photos = [];
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        $this->categoryId = $category->id;
        $this->name = $category->name;
        $this->numero = $category->numero;
        $this->autre = $category->autre;
        $this->description = $category->description;
        $this->short = $category->short;
        $this->price = $category->price;
    }

    public function render()
    {
        return view('livewire.admin.categories.add-category');
    }
}
