<?php

namespace App\Livewire\Admin\Categories;

use Livewire\Component;
use App\Models\Category as CategoryModel;

class Category extends Component
{
    public $categoryId;
    public $name;
    public $numero;
    public $autre;
    public $description;
    public $short;
    public $price;
    public $search = '';
    public $perPage = 3;
    protected $listeners = ['delete'];

    //public $categories;

    /*public function mount(){
        $this->categories = CategoryModel::all();
    }*/

    public function delete($id){
        try {
            CategoryModel::where('id', $id)->delete();
            $this->categories = CategoryModel::all();
            //return $this->redirectRoute('category', navigate: true);
            session()->flash('message', 'Kit supprimé avec succès.');
        }catch (\Exception $e){
            dd($e);
        }
    }


    public function render()
    {
        $categories = CategoryModel::where('name', 'like', '%' . $this->search . '%')
            ->paginate($this->perPage);
        return view('livewire.admin.categories.category', ['categories'=> $categories]);
    }
}
