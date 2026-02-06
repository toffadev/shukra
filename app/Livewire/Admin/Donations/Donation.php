<?php

namespace App\Livewire\Admin\Donations;

use Livewire\Component;
use App\Models\Donation as DonationModel;

class Donation extends Component
{
    public $userId;
    public $donationId;
    public $amount;
    public $categoryId;
    public $anonymous;
    public $message;
    //public $search = '';
    public $perPage = 3;
    protected $listeners = ['delete'];

    public $donations;

    public function mount()
    {
        /*$this->donations = DonationModel::with('user', 'categories')->whereHas('user', function($query) {
            $query->whereIn('role', ['donor']);
        })->get();*/
    }


    public function delete($id){
        try {
            DonationModel::where('id', $id)->delete();
            //$this->donations = DonationModel::all();
            $this->donations = DonationModel::with('user', 'categories')
                ->whereHas('user', function($query) {
                    $query->whereIn('role', ['donor']);
                })
                ->get();
            session()->flash('message', 'Donation supprimé avec succès.');
            //return $this->redirectRoute('donations', navigate: true);
        }catch (\Exception $e){
            dd($e);
        }
    }

    public function render()
    {
        //$donations = DonationModel::paginate($this->perPage);
        $donations = DonationModel::with('user', 'categories')
            ->whereHas('user', function($query) {
                $query->whereIn('role', ['donor']);
            })
            ->paginate($this->perPage);

        return view('livewire.admin.donations.donation', ['donations'=> $donations]);
    }

}
