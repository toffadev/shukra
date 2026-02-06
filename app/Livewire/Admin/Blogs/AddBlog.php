<?php

namespace App\Livewire\Admin\Blogs;

use App\Models\Photo;
use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Blog;

class AddBlog extends Component
{
    use WithFileUploads;
    public $blogId = null;
    public $title;
    public $content;
    public $short;
    public $image;
    public $existingImage;
    public $author;
    public $photos = [];

    /*protected $rules = [
        'title' => 'required|string|max:255',
        'content' => 'required|string',
        'short' => 'nullable|string',
        'image' => $this->blogId ? 'nullable|image|mimes:jpg,jpeg,png|max:2048' : 'required|image|mimes:jpg,jpeg,png|max:2048',
        'author' => 'nullable|string',
        'photos.*' => 'nullable|image|max:10240' // Max 10MB par image
    ];*/
    protected $rules = [
        'title' => 'required|string|max:255',
        'content' => 'required|string',
        'short' => 'nullable|string',
        'author' => 'required|string|max:255',
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'photos.*' => 'nullable|image|max:10240'
    ];
    protected function getValidationRules()
    {
        // Règles de validation conditionnelles
        return [
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'short' => 'nullable|string',
            'author' => 'required|string|max:255',
            'image' => $this->blogId ? 'nullable|image|mimes:jpg,jpeg,png|max:2048' : 'required|image|mimes:jpg,jpeg,png|max:2048',
            'photos.*' => 'nullable|image|max:10240' // Max 10MB par image
        ];
    }

    public function mount($id = null)
    {
        if ($id) {
            $this->blogId = $id;
            $blog = Blog::findOrFail($id);
            $this->title = $blog->title;
            $this->content = $blog->content;
            $this->short = $blog->short;
            $this->author = $blog->author;
            $this->existingImage = $blog->image;
        }
    }

    public function save(){
        //$this->validate();
        $this->validate($this->getValidationRules());

        try {
            if ($this->blogId){
                $blog = Blog::findOrFail($this->blogId);
                $blog->update([
                    'title' => $this->title,
                    'content' => $this->content,
                    'short' => $this->short,
                    'author' => $this->author,
                    'image' => $this->image ? $this->image->store('blogs', 'public') : $blog->image
                ]);
            }else{
                $blog = Blog::create([
                    'title' => $this->title,
                    'content' => $this->content,
                    'short' => $this->short,
                    'author' => $this->author,
                    'image' => $this->image ? $this->image->store('blogs', 'public') : null
                ]);
                // Gestion des photos
                if (!empty($this->photos)) {
                    foreach ($this->photos as $photo) {
                        $photoPath = $photo->store('photos', 'public'); // Stockage dans le répertoire 'storage/app/public/photos'

                        Photo::create([
                            'photo' => $photoPath,
                            'blog_id' => $blog->id,
                        ]);
                    }
                }
            }

        }catch (\Exception $e){
            dd($e);
        }

        $this->resetForm();
        return $this->redirectRoute('blogs', navigate: true);
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName, $this->getValidationRules());
    }


    public function resetForm()
    {
        $this->blogId = null;
        $this->title = '';
        $this->content = '';
        $this->short = '';
        $this->author = '';
        $this->image = '';
        $this->photos = [];
    }

    public function render()
    {
        return view('livewire.admin.blogs.add-blog');
    }
}
