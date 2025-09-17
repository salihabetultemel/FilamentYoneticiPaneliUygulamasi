<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        // 1) Eloquent sorgusu:
        //    - sadece featured (öne çıkan) ve aktif ürünler
        //    - performans için category ilişkisini şimdiden yükle (with)
        //    - en yeni ürünler üstte (latest)
        $products = Product::with('category')
            ->where('is_featured', true)
            ->where('is_active', true)
            ->latest()
            ->get();

        // 2) Veriyi 'frontend.home' adlı Blade görünümüne gönder
        //    compact('products') => ['products' => $products] kısayolu
        return view('frontend.home', compact('products'));
    }
}
