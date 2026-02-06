<?php

namespace App\Livewire\Admin\Conditions;

use App\Models\Condition;
use Livewire\Component;
use Livewire\WithPagination;

class AddCondition extends Component
{
    use WithPagination;

    public $contenu = '';
    public $conditionId = null;

    protected $rules = [
        'contenu' => 'required|string',
    ];

    public function mount($id = null)
    {
        if ($id) {
            $condition = Condition::findOrFail($id);
            $this->conditionId = $condition->id;
            $this->contenu = $condition->contenu;
        }
    }

    public function save()
    {
        $this->validate();

        try {
            if ($this->conditionId) {
                $condition = Condition::findOrFail($this->conditionId);
                $condition->update([
                    'contenu' => $this->contenu,
                ]);
                $message = 'Condition mise à jour avec succès.';
                //dd($message);
            } else {
                Condition::create([
                    'contenu' => $this->contenu,
                ]);
                $message = 'Condition ajoutée avec succès.';
            }
            session()->flash('success', $message); // Utilisation de session()->flash
        } catch (\Exception $e) {
            dd($e);
        }

        $this->resetForm();
        //return $this->redirectRoute('conditions', navigate: true);
        //return redirect()->route('conditions');

    }

    public function edit($id)
    {
        $condition = Condition::findOrFail($id);
        $this->conditionId = $condition->id;
        $this->contenu = $condition->contenu;
    }

    public function resetForm()
    {
        $this->conditionId = null;
        $this->contenu = '';
    }

    public function render()
    {
        return view('livewire.admin.conditions.add-condition');
    }

}
