<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ShopController extends Controller
{
    // Show home page with all sections (ladies, mens, kids)
    public function index()
    {
        return view('shop');
    }
}