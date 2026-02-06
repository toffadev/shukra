<?php

namespace App\Livewire\Admin\Galleries;

use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use App\Models\Gallery;

class Galleries extends Component
{
    use WithFileUploads;
    use WithPagination;

    public $galleryId = null;
    public $name = '';
    public $image; // Pour gérer l'image de la gallerie
    public $search = '';
    public $perPage = 3;
    protected $listeners = ['delete'];

    public function delete($id){
        try {
            $gallery = Gallery::findOrFail($id);
            if ($gallery->image) {
                Storage::disk('public')->delete($gallery->image);
            }
            $gallery->delete();
            $this->galleries = Gallery::all();
            $this->resetPage();
            session()->flash('message', 'Gallérie supprimé avec succès.');
        }catch (\Exception $e){
            dd($e);
        }
    }
    public function render()
    {
        $galleries = Gallery::where('name', 'like', '%' . $this->search . '%')
            ->paginate($this->perPage);
        return view('livewire.admin.galleries.galleries', ['galleries' => $galleries]);
    }
}
