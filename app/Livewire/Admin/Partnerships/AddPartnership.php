<?php

namespace App\Livewire\Admin\Partnerships;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Partnership;

class AddPartnership extends Component
{
    use WithFileUploads;

    public $partnershipId = null;
    public $name = '';
    public $description = '';
    public $link = '';
    public $image; // Pour gérer l'image du partenariat
    public $contact_info = '';
    public $partnership;
    public $existingImage;

    protected $rules = [
        'name' => 'required|string|max:255',
        'description' => 'required|string',
        'link' => 'nullable|string|max:255',
        'image' => 'required|image|max:10240', // Max 10MB pour l'image
        'contact_info' => 'nullable|string|max:255',
    ];

    protected function getValidationRules()
    {
        // Règles de validation conditionnelles
        return [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'link' => 'nullable|string',
            'contact_info' => 'nullable|string|max:255',
            'image' => $this->partnershipId ? 'nullable|image|mimes:jpg,jpeg,png|max:2048' : 'required|image|mimes:jpg,jpeg,png|max:2048',
        ];
    }

    public function mount($id = null)
    {
        if ($id) {
            $this->partnershipId = $id;
            $partnership = Partnership::findOrFail($id);
            $this->name = $partnership->name;
            $this->description = $partnership->description;
            $this->link = $partnership->link;
            $this->existingImage = $partnership->image;
            $this->contact_info = $partnership->contact_info;
        }
    }

    public function save()
    {
        //$this->validate();
        $this->validate($this->getValidationRules());

        try {
            if ($this->partnershipId) {
                $partnership = Partnership::findOrFail($this->partnershipId);
                $partnership->update([
                    'name' => $this->name,
                    'description' => $this->description,
                    'link' => $this->link,
                    'image' => $this->image ? $this->image->store('partnerships', 'public') : $partnership->image,
                    'contact_info' => $this->contact_info,
                ]);
            } else {
                $partnership = Partnership::create([
                    'name' => $this->name,
                    'description' => $this->description,
                    'link' => $this->link,
                    'image' => $this->image ? $this->image->store('partnerships', 'public') : null,
                    'contact_info' => $this->contact_info,
                ]);
            }
        } catch (\Exception $e) {
            dd($e);
        }

        $this->resetForm();
        return $this->redirectRoute('partnerships'); // Redirection après l'ajout ou la mise à jour
    }

    public function resetForm()
    {
        $this->partnershipId = null;
        $this->name = '';
        $this->description = '';
        $this->link = '';
        $this->image = null;
        $this->contact_info = '';
    }

    public function render()
    {
        return view('livewire.admin.partnerships.add-partnership');
    }
}
