<?php

namespace App\Livewire\Clients;

use Livewire\Component;
use App\Models\Donation;

class DonationTotal extends Component
{
    public $totalDonations;

    public function mount()
    {
        $this->updateTotalDonations();
    }

    public function updateTotalDonations()
    {
        $this->totalDonations = Donation::where('status', 'completed')->sum('amount');
    }

    public function render()
    {
        return view('livewire.clients.donation-total');
    }
}
