<?php

namespace App\Livewire\Admin\Conditions;

use App\Models\Condition;
use Livewire\Component;
use Livewire\WithPagination;

class Conditions extends Component
{
    use WithPagination;

    public $conditionId;
    public $search = '';
    public $perPage = 10;
    public $contenu;
    protected $listeners = ['delete'];

    public function mount()
    {
        $condition = Condition::first();
        if ($condition) {
            return redirect()->route('editcondition', ['id' => $condition->id]);
        }
    }

    public function delete($id)
    {
        try {
            Condition::where('id', $id)->delete();
            session()->flash('message', 'Condition supprimée avec succès.');
        } catch (\Exception $e) {
            dd($e);
        }
    }

    public function render()
    {
        $conditions = Condition::where('contenu', 'like', '%' . $this->search . '%')
            ->paginate($this->perPage);

        return view('livewire.admin.conditions.conditions', [
            'conditions' => $conditions,
        ]);
    }
}

