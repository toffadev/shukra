<?php

namespace App\Livewire\Admin\Categories;

use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Category;
use App\Models\Photo;
class CategoryPhotos extends Component
{
    use WithFileUploads;

    public $category;
    //public $photo;
    public $photos = [];
    public $existingPhotos = [];

    public function mount($categoryId)
    {
        /*$this->category = Category::findOrFail($categoryId);*/
        $this->category = Category::find($categoryId); // Assurez-vous que vous avez une catégorie valide
        //$this->photos = $this->category->photos;
        $this->existingPhotos = $this->category->photos;
    }

    public function addPhotos()
    {
        $this->validate([
            'photos.*' => 'required|image|max:10240' // Max 10MB par image
        ]);

       // dd($this->category->id);

        foreach ($this->photos as $photo) {
            $photoPath = $photo->store('photos', 'public'); // Stockage dans le répertoire 'storage/app/public/photos'

            Photo::create([
                'photo' => $photoPath,
                'category_id' => $this->category->id,
            ]);
        }

        $this->existingPhotos = $this->category->photos;
        $this->photos = [];
        //$this->mount($this->category->id);
        session()->flash('message', 'Images ajoutées avec succès.');
    }

    public function deletePhoto($photoId)
    {
        $photo = Photo::findOrFail($photoId);
        Storage::disk('public')->delete($photo->photo);
        $photo->delete();
        $this->existingPhotos = $this->category->photos;
        session()->flash('message', 'Image supprimée avec succès.');
    }

    public function render()
    {
        return view('livewire.admin.categories.category-photos', [
            'existingPhotos' => $this->existingPhotos,
        ]);
    }
}
