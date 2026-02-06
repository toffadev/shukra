<?php

namespace App\Livewire\Admin\Faqs;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Faq as FaqModel;

class Faq extends Component
{
    use WithPagination;

    public $faqId;
    public $question;
    public $answer;
    public $is_active = true; // Par défaut actif
    public $search = '';
    public $perPage = 10;
    protected $listeners = ['delete'];

    public function delete($id)
    {
        try {
            FaqModel::where('id', $id)->delete();
            session()->flash('message', 'FAQ supprimée avec succès.');
        } catch (\Exception $e) {
            dd($e);
        }
    }


    public function render()
    {
        $faqs = FaqModel::where('question', 'like', '%' . $this->search . '%')
            ->paginate($this->perPage);

        return view('livewire.admin.faqs.faq', [
            'faqs' => $faqs,
        ]);
    }
}
