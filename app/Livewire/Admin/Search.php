<?php

namespace App\Livewire\Admin;

use Livewire\Component;

class Search extends Component
{
    public $search = '';

    public function updatedSearch()
    {
        // Envoyer un événement pour notifier d'autres composants
        $this->dispatch('search-updated', $this->search);
    }

    public function render()
    {
        return view('livewire.admin.search');
    }
}
