<?php

namespace App\Http\Controllers;
use App\Models\Products;

use Illuminate\Http\Request;

class UpdateproductController extends Controller
{
    
    
public function edit($id)
{
    $product = Products::findOrFail($id);
    return view('update_product', compact('product'));
}

public function update(Request $request, $id)
{
    $product = Products::findOrFail($id);

    $request->validate([
        'name' => 'required',
        'price' => 'required',
        'description' => 'required',
        'quantity' => 'required',
        'photo' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
    ]);

    if ($request->hasFile('photo')) {
        $imagePath = $request->file('photo')->store('images', 'public');
        $product->photo = $imagePath;
    }

    $product->name = $request->name;
    $product->price = $request->price;
    $product->description = $request->description;
    $product->quantity = $request->quantity;

    $product->save();

    return redirect()->route('showProducts')->with('success', 'Product updated successfully!');
}
}

