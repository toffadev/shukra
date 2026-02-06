<?php

namespace App\Http\Controllers;

use App\Models\Partnership;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index()
    {
        $partnerships = Partnership::latest()->get();
        return view('client.galleries', compact('partnerships'));
    }
}
