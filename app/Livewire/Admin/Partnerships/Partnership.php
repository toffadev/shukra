<?php

namespace App\Livewire\Admin\Partnerships;

use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use App\Models\Partnership as PartnershipModel;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Partnership extends Component
{
    use WithFileUploads;
    use WithPagination;

    public $partnershipId;
    public $name = '';
    public $description = '';
    public $link = null;
    public $image; // Pour gérer l'image du partenariat
    public $contact_info = '';
    public $search = '';
    public $perPage = 3;
    protected $listeners = ['delete'];

    public function delete($id)
    {
        try {
            $partnership = PartnershipModel::findOrFail($id);
            if ($partnership->image) {
                Storage::disk('public')->delete($partnership->image);
            }
            $partnership->delete();
            $this->partnerships = Partnership::all();
            session()->flash('message', 'Partenaire supprimé avec succès.');
            //return $this->redirectRoute('partnerships', navigate: true);
        } catch (\Exception $e) {
            dd($e);
        }
    }

    public function render()
    {
        $partnerships = PartnershipModel::where('name', 'like', '%' . $this->search . '%')
            ->paginate($this->perPage);
        return view('livewire.admin.partnerships.partnership', [
            'partnerships' => $partnerships,
        ]);
    }
}
