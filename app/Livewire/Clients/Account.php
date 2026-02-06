<?php

namespace App\Livewire\Clients;

use App\Models\Donation;
use App\Models\Order as OrderModel;
use App\Models\OrderItem;
use Livewire\Component;
use Livewire\WithPagination;

class Account extends Component
{
    use WithPagination;
    public $userId;
    public $totalAmount;
    public $status;
    public $orderId;
    public $statusFilter = ''; // Pour filtrer par statut
    public $sortColumn = 'created_at'; // Colonne à trier
    public $sortDirection = 'desc'; // Direction du tri (asc ou desc)

    public $selectedOrderItems = []; // Déclaration de la propriété
    public $showModal = false;
    public $search = '';
    public $perPage = 10;
    //protected $validSortColumns = ['created_at', 'total_amount'];
    protected $validSortColumns = ['created_at', 'total_amount', 'amount']; // Ajout de 'amount' pour les dons
    public $activeTab = 'orders';

    // A cause edition :
    public $lastPaidOrder; // For storing the last paid order
    public $delivery_address1;
    public $delivery_address2;
    public $delivery_city;
    public $delivery_state;
    public $delivery_postal_code;
    public $delivery_country;
    public $phone_number;

    public function mount()
    {
        // Retrieve the last paid order for the logged-in user
        $user = auth()->user();
        $this->lastPaidOrder = OrderModel::where('user_id', $user->id)
            ->where('status', 'paid')
            ->latest()
            ->first();

        // Pre-fill the fields with the last paid order's delivery information
        if ($this->lastPaidOrder) {
            $this->delivery_address1 = $this->lastPaidOrder->delivery_address1;
            $this->delivery_address2 = $this->lastPaidOrder->delivery_address2;
            $this->delivery_city = $this->lastPaidOrder->delivery_city;
            $this->delivery_state = $this->lastPaidOrder->delivery_state;
            $this->delivery_postal_code = $this->lastPaidOrder->delivery_postal_code;
            $this->delivery_country = $this->lastPaidOrder->delivery_country;
            $this->phone_number = $this->lastPaidOrder->phone_number;
        }
    }

    public function updateDeliveryInfo()
    {
        // Update the delivery information in the last paid order
        $this->validate([
            'delivery_address1' => 'required|string|max:255',
            'delivery_city' => 'required|string|max:255',
            'delivery_country' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
        ]);

        if ($this->lastPaidOrder) {
            $this->lastPaidOrder->update([
                'delivery_address1' => $this->delivery_address1,
                'delivery_address2' => $this->delivery_address2,
                'delivery_city' => $this->delivery_city,
                'delivery_state' => $this->delivery_state,
                'delivery_postal_code' => $this->delivery_postal_code,
                'delivery_country' => $this->delivery_country,
                'phone_number' => $this->phone_number,
            ]);

            session()->flash('message', 'Informations de livraison mises à jour avec succès');
        }
    }

    public function viewOrderItems($orderId){
        $this->selectedOrderItems = OrderItem::where('order_id', $orderId)->with('category')->get();
        $this->showModal = true;
    }

    public function setActiveTab($tab)
    {
        $this->activeTab = $tab;
    }

    public function closeModal(){
        $this->activeTab = 'orders';
        $this->showModal = false; // Fonction pour fermer le modal
    }

    public function render()
    {
        // Récupérer l'utilisateur connecté
        $user = auth()->user();
        if (!in_array($this->sortColumn, $this->validSortColumns)) {
            $this->sortColumn = 'created_at'; // Valeur par défaut
        }

        $orders = OrderModel::where('user_id', $user->id)
            ->when($this->statusFilter, function ($query) {
                return $query->where('status', $this->statusFilter);
            })
            ->where('status', 'like', '%' . $this->search . '%')
            ->orderBy($this->sortColumn, $this->sortDirection)
            ->paginate($this->perPage);

        $donations = Donation::where('user_id', $user->id)
            ->when($this->statusFilter, function ($query) {
                return $query->where('status', $this->statusFilter);
            })
            ->where('status', 'like', '%' . $this->search . '%')
            ->orderBy($this->sortColumn === 'total_amount' ? 'amount' : $this->sortColumn, // Utilisation de 'amount' pour les dons
                $this->sortDirection)
            ->paginate($this->perPage);

        return view('livewire.clients.account', [
            'orders' => $orders,
            'donations' => $donations,
            'selectedOrderItems' => $this->selectedOrderItems,
            'activeTab' => $this->activeTab
        ])->layout('composants.layouts.app_livewire');
    }
}
