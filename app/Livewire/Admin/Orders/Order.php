<?php

namespace App\Livewire\Admin\Orders;

use Livewire\Component;
use App\Models\Order as OrderModel;
use App\Models\OrderItem;
use App\Models\User;
use Livewire\WithPagination;

class Order extends Component
{
    use WithPagination;
    public $userId;
    public $totalAmount;
    public $status;
    public $orderId;

    //public $orders;
    public $selectedOrderItems = []; // Déclaration de la propriété
    public $showModal = false;
    public $search = '';
    public $perPage = 3;
    protected $listeners = ['delete'];

    public function mount(){
    }

    public function viewOrderItems($orderId){
        $this->selectedOrderItems = OrderItem::where('order_id', $orderId)->with('category')->get();
        $this->showModal = true;
    }

    public function delete($id){
        try {
            OrderModel::where('id', $id)->delete();
            $this->orders = OrderModel::all();
            session()->flash('message', 'Commande supprimé avec succès.');
            //return $this->redirectRoute('orders', navigate: true);
        }catch (\Exception $e){
            dd($e);
        }
    }

    public function closeModal(){
        $this->showModal = false; // Fonction pour fermer le modal
    }

    public function render()
    {
        /*return view('livewire.admin.orders.order', [
            'selectedOrderItems' => $this->selectedOrderItems,
        ]);*/
        $orders = OrderModel::where('status', 'like', '%' . $this->search . '%')
            ->with('user') // Assurer que les utilisateurs sont chargés pour chaque commande
            ->paginate($this->perPage);

        return view('livewire.admin.orders.order', [
            'orders' => $orders, // Passer les commandes au composant de vue
            'selectedOrderItems' => $this->selectedOrderItems,
        ]);
    }
}
