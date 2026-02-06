<?php

namespace App\Livewire\Admin\Payments;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Payment;
use App\Models\User;
use App\Models\Order;
use App\Models\Donation;

class Payments extends Component
{
    use WithPagination;

    public $userId;
    public $paymentId;
    public $amount;
    public $methodType;
    public $details;
    public $status;
    public $numero;
    public $autre;
    public $perPage = 3;
    protected $listeners = ['delete'];

    public $selectedPaymentDetails = [];
    public $showModal = false;
    public $search = '';

    public function mount()
    {
        // Initialisation si nécessaire
    }

    public function viewPaymentDetails($paymentId)
    {
        $this->selectedPaymentDetails = Payment::with('user', 'order', 'donation')
            ->find($paymentId);

        if ($this->selectedPaymentDetails) {
            $this->showModal = true;
        } else {
            session()->flash('error', 'Détails du paiement introuvables.');
        }
    }

    public function delete($id)
    {
        try {
            Payment::where('id', $id)->delete();
            $this->resetPage(); // Réinitialiser la pagination après la suppression
            session()->flash('message', 'Paiement supprimé avec succès.');
        } catch (\Exception $e) {
            dd($e);
        }
    }

    public function closeModal()
    {
        $this->showModal = false;
    }

    public function render()
    {
        $payments = Payment::where('method_type', 'like', '%' . $this->search . '%')
            ->with('user', 'order', 'donation')
            ->paginate($this->perPage);

        return view('livewire.admin.payments.payments', [
            'payments' => $payments,
            'selectedPaymentDetails' => $this->selectedPaymentDetails,
        ]);
    }
}
