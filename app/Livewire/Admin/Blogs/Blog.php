<?php

namespace App\Livewire\Admin\Blogs;

use Livewire\Component;
use App\Models\Blog as BlogModel;

class Blog extends Component
{
    public $blogId;
    public $title;
    public $slug;
    public $content;
    public $short;
    public $image;
    public $author;
    public $search = '';
    public $perPage = 3;
    protected $listeners = ['delete'];
    //public $blogs;

    /*public function mount()
    {
        // Récupérer tous les blogs au moment du montage du composant
        $this->blogs = BlogModel::all();
    }*/

    public function delete($id)
    {
        try {
            // Supprimer le blog avec l'id correspondant
            BlogModel::where('id', $id)->delete();

            // Rediriger après suppression
            //return $this->redirectRoute('blogs', navigate: true);
            $this->blogs = BlogModel::all();
            session()->flash('message', 'Blog supprimé avec succès.');
        } catch (\Exception $e) {
            dd($e);
        }
    }

    public function render()
    {
        $blogs = BlogModel::where('title', 'like', '%' . $this->search . '%')
            ->paginate($this->perPage);
       // dd($blogs);
        // Passer les blogs à la vue Livewire
        return view('livewire.admin.blogs.blog', ['blogs' => $blogs]);
    }
}
