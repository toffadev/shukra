<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Partnership;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index()
    {

        $blogs = Blog::latest()->paginate(10);
        return view('client.blogs', compact( 'blogs'));
    }

    public function show($slug)
    {
        $categories = Category::with(['products', 'photos'])->latest()->get();
        $blogs = Blog::latest()->get();
        $blog = Blog::where('slug', $slug)->with('photos')->firstOrFail();
        $partnerships = Partnership::latest()->get();
        return view('client.single_blog', compact('blog', 'categories', 'blogs','partnerships'));
    }

}
