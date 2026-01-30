<?php

namespace App\Http\Controllers;

use App\Models\Products;
use Illuminate\Http\Request;

class DeleteController extends Controller
{
    public function destroy($id)
{
    $product = Products::find($id);

    if (!$product) {
        return redirect()->route('showProducts')
                         ->with('error', 'Product not found.');
    }

    $product->delete();

    return redirect()->route('showProducts')
                     ->with('success', 'Product deleted successfully.');
}

}
