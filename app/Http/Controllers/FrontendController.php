<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::latest()->take(8)->get();
        return view('home', compact('featuredProducts'));
    }
}