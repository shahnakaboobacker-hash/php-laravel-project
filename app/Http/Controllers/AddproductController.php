<?php

namespace App\Http\Controllers;
use App\Models\Products;

use Illuminate\Http\Request;

class AddproductController extends Controller
{
    public function addproduct()
    {
        return view('add_product');
    }

  public function add(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:100',
        'photo' => 'required|image|mimes:jpg,png,jpeg|max:2048',
        'price' => 'required',
        'description' => 'required|string|max:225',
        'quantity' => 'required',
    ]);

    // Store image inside storage/app/public/images
    $imagePath = $request->file('photo')->store('images', 'public');

    Products::create([
        'name' => $request->name,
        'photo' => $imagePath,    // <-- save only the path: images/filename.jpg
        'price' => $request->price,
        'description' => $request->description,
        'quantity' => $request->quantity,
    ]);

    return redirect()->route('showProducts')->with('success', 'Product added successfully!');
}
}