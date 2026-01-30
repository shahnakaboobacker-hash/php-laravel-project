<?php

namespace App\Http\Controllers;
use App\Models\Products;

use Illuminate\Http\Request;

class ViewcartController extends Controller
{
   
    
    


  

    // Add product to cart
   public function addToCart(Request $request)
{
    if (!$request->id) {
        return back()->with('error', 'Product ID missing!');
    }

    $cart = session()->get('cart', []);
    $productId = $request->id;

    if (isset($cart[$productId])) {
        $cart[$productId]['quantity'] += 1;
    } else {
        $cart[$productId] = [
            "id"      => $request->id,
            "name"    => $request->name,
            "price"   => $request->price,
            "image"   => $request->image,
            "quantity" => 1
        ];
    }

    session()->put('cart', $cart);

   

        return back()->with('success', 'Item added successfully!');

        // return redirect()->route('cartview')->with('success', 'Product added to cart!');
    }

    // Show cart page
    public function cart()
    {
        $cart = session()->get('cart', []);
        return view('viewcart', compact('cart'));
    }

    // Remove item
    public function removeItem(Request $request)
    {
        $cart = session()->get('cart');

        if (isset($cart[$request->id])) {
            unset($cart[$request->id]);
            session()->put('cart', $cart);
        }

        return back()->with('success', 'Item removed successfully!');
    }

     public function update(Request $request)
    {
        $cart = session()->get('cart', []);

        $id = $request->id;
        $quantity = $request->quantity;

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = max(1, $quantity);
        }

        session()->put('cart', $cart);
        return redirect()->back();
    }
}


