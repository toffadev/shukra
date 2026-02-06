<?php

namespace App\Livewire\Admin\Testimonials;

use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use App\Models\Testimonial as TestimonialModel;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Testimonial extends Component
{
    use WithFileUploads;
    use WithPagination;

    public $testimonialId = null;
    public $author = '';
    public $beneficiary = '';
    public $short = '';
    public $content = '';
    public $image; // Pour gérer l'image du témoignage
    public $search = '';
    public $perPage = 3;
    protected $listeners = ['delete'];

    public function delete($id)
    {
        try {
            $testimonial = TestimonialModel::findOrFail($id);
            if ($testimonial->image) {
                Storage::disk('public')->delete($testimonial->image);
            }
            $testimonial->delete();
            $this->testimonials = TestimonialModel::all(); // Recharge tous les témoignages
            session()->flash('message', 'Témoignage supprimé avec succès.');
            //return $this->redirectRoute('testimonials', navigate: true);
        } catch (\Exception $e) {
            dd($e);
        }
    }

    public function render()
    {
        $testimonials = TestimonialModel::where('author', 'like', '%' . $this->search . '%')
            ->paginate($this->perPage);
        return view('livewire.admin.testimonials.testimonial', [
            'testimonials' => $testimonials,
        ]);
    }
}
