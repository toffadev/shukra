<?php

namespace App\Livewire\Admin\Galleries;

use App\Models\Gallery;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\On;

class AddGallery extends Component
{
    use WithFileUploads;
    public $galleryId = null;
    public $name = '';
    public $image; // Pour gérer l'image du gallerie
    public $existingImage;
    public $type = 'image';

    /*protected $rules = [
        'name' => 'required|string|max:255',
        'image' => 'required|image|max:10240', // Max 10MB pour l'image
        'type' => 'required|in:image,video,youtube',
    ];*/

    protected function getValidationRules()
    {
        // Règles de validation conditionnelles
        return [
            'name' => 'required|string|max:255',
            /*'image' => $this->galleryId ? 'nullable|image|mimes:jpg,jpeg,png|max:2048' : 'required|image|mimes:jpg,jpeg,png|max:2048',*/
            /*'image' => $this->type === 'youtube' ? 'nullable|url' : 'nullable|file|max:10240',*/ // Taille max de 10MB
            'image' => $this->getImageValidationRule(),
            'type' => 'required|in:image,video,youtube',

        ];
    }

    protected function getImageValidationRule()
    {
        switch ($this->type) {
            case 'image':
                return 'nullable|image|mimes:jpg,jpeg,png|max:2048';
            case 'video':
                return 'nullable|file|mimetypes:video/mp4,video/mpeg,video/quicktime|max:10240';
            case 'youtube':
                return 'nullable|url';
            default:
                return 'nullable';
        }
    }

    public function mount($id = null)
    {
        if ($id) {
            $this->galleryId = $id;
            $gallery = Gallery::findOrFail($id);
            $this->name = $gallery->name;
            $this->existingImage = $gallery->image;
            $this->type = $gallery->type; // Préremplir le type de média
        }
    }


    public function updatedType()
    {
        $this->reset('image');
        $this->dispatch('type-changed', newType: $this->type);
        \Log::info('Type updated to: ' . $this->type); // Ajout d'un log pour le débogage
    }

    #[On('type-changed')]
    public function handleTypeChanged($newType)
    {
        \Log::info('Type changed event received: ' . $newType);
    }

    public function save()
    {
        //$this->validate();
        //dd($this->all());
        $this->validate($this->getValidationRules());

        try {
            /*$imagePath = $this->image && $this->type !== 'youtube'
                ? $this->image->store('galleries', 'public') : $this->image;*/
            $imagePath = $this->processImage();
            if ($this->galleryId) {
                $gallery = Gallery::findOrFail($this->galleryId);
                $gallery->update([
                    'name' => $this->name,
                    /*'image' => $this->image ? $this->image->store('galleries', 'public') : $gallery->image*/
                    'image' => $imagePath ?? $gallery->media,
                    'type' => $this->type,
                ]);
            } else {
                $gallery = Gallery::create([
                    'name' => $this->name,
                    /*'image' => $this->image ? $this->image->store('galleries', 'public') : null*/
                    'image' => $imagePath,
                    'type' => $this->type,
                ]);
            }
        } catch (\Exception $e) {
            dd($e);
        }

        $this->resetForm();
        return $this->redirectRoute('galleries'); // Redirection après l'ajout ou la mise à jour
    }

    protected function processImage()
    {
        if (!$this->image) {
            return null;
        }

        if ($this->type === 'youtube') {
            return $this->image; // Return the YouTube URL directly
        }

        // For image and video, store the file
        return $this->image->store('galleries', 'public');
    }

    public function resetForm()
    {
        $this->galleryId = null;
        $this->name = '';
        $this->image = null;
    }
    public function render()
    {
        return view('livewire.admin.galleries.add-gallery');
    }
}
