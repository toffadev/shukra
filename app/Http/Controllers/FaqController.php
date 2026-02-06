<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Partnership;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index()
    {
        $partnerships = Partnership::latest()->get();
        $faqs = Faq::latest()->get();
        return view('client.faqs', compact('partnerships', 'faqs'));
    }
}
