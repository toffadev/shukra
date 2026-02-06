<?php

namespace App\Livewire\Admin\Users;

use Livewire\Component;
use App\Models\User as UserModel;

class User extends Component
{
    public $userId;
    public $name;
    public $email;
    public $phoneNumber;
    public $address;
    public $role;
    public $search = '';
    public $perPage = 3;
    protected $listeners = ['delete'];

    //public $users;

    public function delete($id){
        try {
            UserModel::where('id', $id)->delete();
            //$this->users = UserModel::all();
            session()->flash('message', 'Utilisateur supprimé avec succès.');
            //return $this->redirectRoute('users', navigate: true);
        }catch (\Exception $e){
            dd($e);
        }
    }

    public function render()
    {

        /*$users = UserModel::where('name', 'like', '%' . $this->search . '%')
            ->paginate($this->perPage);*/

        $users = UserModel::where('role', '!=', 'admin') // Exclure les admins
        ->where('name', 'like', '%' . $this->search . '%') // Recherche par nom
        ->paginate($this->perPage);

        //dd($users);
        return view('livewire.admin.users.user', ['utilisateurs' => $users]);
    }
}
