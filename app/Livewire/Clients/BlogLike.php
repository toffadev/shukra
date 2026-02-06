<?php

namespace App\Livewire\Clients;

use Livewire\Component;
use App\Models\Blog;

class BlogLike extends Component
{
    public $blog;

    public function mount(Blog $blog)
    {
        $this->blog = $blog;
    }

    public function incrementLikes()
    {
        $this->blog->increment('likes');
        $this->blog->refresh();
    }

    public function render()
    {
        return view('livewire.clients.blog-like');
    }
}
