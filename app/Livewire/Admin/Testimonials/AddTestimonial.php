<?php

namespace App\Livewire\Admin\Testimonials;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Testimonial;
use Livewire\WithPagination;

class AddTestimonial extends Component
{
    use WithFileUploads;
    use WithPagination;

    public $testimonialId = null;
    public $author = '';
    public $beneficiary = '';
    public $short = '';
    public $content = '';
    public $image;
    public $existingImage;

    protected $rules = [
        'author' => 'required|string|max:255',
        'beneficiary' => 'nullable|string|max:255',
        'short' => 'required|string',
        'content' => 'nullable|string',
        'image' => 'nullable|image|max:10240', // Max 10MB pour l'image
    ];

    protected function getValidationRules()
    {
        // Règles de validation conditionnelles
        return [
            'author' => 'required|string|max:255',
            'beneficiary' => 'nullable|string|max:255',
            'short' => 'nullable|string',
            'content' => 'required|string',
            'image' => $this->testimonialId ? 'nullable|image|mimes:jpg,jpeg,png|max:2048' : 'required|image|mimes:jpg,jpeg,png|max:2048',
        ];
    }

    public function mount($id = null)
    {
        if ($id) {
            $this->testimonialId = $id;
            $testimonial = Testimonial::findOrFail($id);
            $this->author = $testimonial->author;
            $this->beneficiary = $testimonial->beneficiary;
            $this->short = $testimonial->short;
            $this->content = $testimonial->content;
            $this->existingImage = $testimonial->image;
        }
    }

    public function save()
    {
        //$this->validate();
        $this->validate($this->getValidationRules());

        try {
            if ($this->testimonialId) {
                $testimonial = Testimonial::findOrFail($this->testimonialId);
                $testimonial->update([
                    'author' => $this->author,
                    'beneficiary' => $this->beneficiary,
                    'short' => $this->short,
                    'content' => $this->content,
                    'image' => $this->image ? $this->image->store('testimonials', 'public') : $testimonial->image,
                ]);
            } else {
                $testimonial = Testimonial::create([
                    'author' => $this->author,
                    'beneficiary' => $this->beneficiary,
                    'short' => $this->short,
                    'content' => $this->content,
                    'image' => $this->image ? $this->image->store('testimonials', 'public') : null,
                ]);
            }
        } catch (\Exception $e) {
            dd($e);
        }

        $this->resetForm();
        return redirect()->route('testimonials'); // Redirection après l'ajout ou la mise à jour
    }

    public function resetForm()
    {
        $this->testimonialId = null;
        $this->author = '';
        $this->beneficiary = '';
        $this->short = '';
        $this->content = '';
        $this->image = null;
    }

    public function render()
    {
        return view('livewire.admin.testimonials.add-testimonial');
    }

}
