<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Condition;
use App\Models\Faq;
use App\Models\Gallery;
use App\Models\Partnership;
use App\Models\Product;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    public function index()
    {
        // Récupérer les trois dernières catégories avec leurs photos
        //$categories = Category::with('photos')->latest()->take(3)->get();
        //$categories = Category::with('photos')->latest()->get();
        $categories = Category::with(['products', 'photos'])->latest()->get();
        $products = Product::latest()->take(8)->get();
        $blogs = Blog::latest()->get();
        $testimonials = Testimonial::latest()->get();
        $partnerships = Partnership::latest()->get();
        $galleries = Gallery::latest()->get();
        $faqs = Faq::latest()->take(3)->get();
        return view('client.index', compact('categories', 'faqs', 'blogs', 'testimonials', 'partnerships', 'galleries'));
    }

    public function fetchProductsByCategory($categoryId)
    {
        $products = Product::where('category_id', $categoryId)->get();
        //dd($products);
        if ($products->isEmpty()) {
            return response()->json(['message' => 'Aucun produit trouvé'], 404);
        }
        return response()->json($products);
    }

    public function show($slug)
    {
        // Récupérer la catégorie par son slug
        $category = Category::where('slug', $slug)->with('products', 'photos')->firstOrFail();
        $categories = Category::with(['products', 'photos'])->latest()->get();
        $partnerships = Partnership::latest()->get();

        // Retourner la vue avec la catégorie, les produits et les photos
        return view('client.categories.show', compact('category', 'partnerships', 'categories'));
    }

    public function about()
    {
        $categories = Category::with(['products', 'photos'])->latest()->get();
        $partnerships = Partnership::latest()->get();
        $galleries = Gallery::latest()->get();
        return view('client.about', compact('categories', 'partnerships', 'galleries'));
    }

    public function condition()
    {
        $partnerships = Partnership::latest()->get();
        $condition = Condition::first();

        //dd($condition);
        return view('client.condition', compact('partnerships', 'condition'));
    }

}
