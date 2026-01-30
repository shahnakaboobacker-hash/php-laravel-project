<?php

namespace App\Http\Controllers;
use App\Models\Products;

use Illuminate\Http\Request;

class IndexController extends Controller
{
    public function index()
    {
        // -------------------------------
        // TOP BANNER SECTION
        // -------------------------------
        $topSection = [
            'title' => "We Are Proudly Launching Our Newly Designs...",
            'description' => "Immerse yourself in a world of elegance and creativity as we unveil our latest fashion collections designed to inspire, refine, and elevate your style.",
            'image' => "images/pinhang.jpg"
        ];

        // -------------------------------
        // HIGHLIGHT FEATURES (Free Delivery, Quality, Packaging, Returns)
        // -------------------------------
        $features = [
            [
                'icon' => 'images/deli.jpg',
                'title' => 'Free Delivery',
                'text'  => 'Fast and trusted delivery for every order.'
            ],
            [
                'icon' => 'images/tick.jpg',
                'title' => 'Quality Guarantee',
                'text'  => 'Every product is crafted with premium quality.'
            ],
            [
                'icon' => 'images/box.jpg',
                'title' => 'Special Packaging',
                'text'  => 'Stylish and safe packaging for every purchase.'
            ],
            [
                'icon' => 'images/glbl.jpg',
                'title' => 'Free Global Returns',
                'text'  => 'Easy and secure returns from anywhere worldwide.'
            ],
        ];

        // -------------------------------
        // ILARIA BRAND INTRO SECTION
        // -------------------------------
        $ilariaIntro = [
            'title' => 'I L A R I A',
            'text'  => "Ilaria embraces the art of timeless beauty with designs crafted to elevate every moment. Blending refined elegance with modern charm, each creation reflects comfort, grace, and effortless style."
        ];

        // -------------------------------
        // FOOTER COLUMNS
        // -------------------------------
        $customerSupport = [
            "Customer Services",
            "Contact Us",
            "Track Order",
            "Shipping Info",
            "Return & Exchange",
            "Affiliate Program",
            "Sale Seasons",
            "Review Section",
        ];

        $quickLinks = [
            "FAQs",
            "Size Chart",
            "Find a Store",
            "Site Map",
            "Gift Card",
            "Offer Prices",
            "Trift Store",
        ];

        $helps = [
            "Terms & Conditions",
            "Reporting",
            "Documentation",
            "Support Policy",
            "Privacy",
            "QR Code",
            "Review Section",
        ];

        // -------------------------------
        // FINAL RETURN — SEND EVERYTHING
        // -------------------------------
        return view('index', compact(
            'topSection',
            'features',
            'ilariaIntro',
            'customerSupport',
            'quickLinks',
            'helps'
        ));
    }

     public function showproducts()
{
    $products = Products::all();
    return view('index', compact('products'));
}
}
