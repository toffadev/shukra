<?php

namespace App\Livewire\Admin\Blogs;

use App\Models\Blog;
use App\Models\Photo;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class BlogPhotos extends Component
{
    use WithFileUploads;

    public $category;
    public $photos = [];
    public $existingPhotos = [];

    public function mount($categoryId)
    {
        $this->category = Blog::find($categoryId); // Assurez-vous que vous avez une catégorie valide
        $this->existingPhotos = $this->blog->photos;
    }

    public function addPhotos()
    {
        $this->validate([
            'photos.*' => 'required|image|max:10240' // Max 10MB par image
        ]);

        foreach ($this->photos as $photo) {
            $photoPath = $photo->store('photos', 'public'); // Stockage dans le répertoire 'storage/app/public/photos'

            Photo::create([
                'photo' => $photoPath,
                'blog_id' => $this->blog->id,
            ]);
        }

        $this->existingPhotos = $this->blog->photos;
        $this->photos = [];
        //$this->mount($this->category->id);
        session()->flash('message', 'Images ajoutées avec succès.');
    }

    public function deletePhoto($photoId)
    {
        $photo = Photo::findOrFail($photoId);
        Storage::disk('public')->delete($photo->photo);
        $photo->delete();
        $this->existingPhotos = $this->blog->photos;
        session()->flash('message', 'Image supprimée avec succès.');
    }
    public function render()
    {
        return view('livewire.admin.blogs.blog-photos', [
            'existingPhotos' => $this->existingPhotos,
        ]);
    }
}
