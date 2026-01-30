<?php

namespace App\Http\Controllers;
use App\Models\Products;

use Illuminate\Http\Request;

class ViewproductController extends Controller
{
    public function viewproduct()
    {
        return view('view_product');
    }

    public function showProducts()
{
    $products = Products::all();
    return view('view_product', compact('products'));
}

}
