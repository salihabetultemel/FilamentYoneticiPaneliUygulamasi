<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;

class CategoryController extends Controller
{
    public function show(string $slug)
    {
        // 1) Slug'a göre kategoriyi bul (bulunamazsa 404)
        $category = Category::where('slug', $slug)->firstOrFail();

        // 2) İlişkiden aktif ürünleri çek
        //    performans için kategori ilişkisi product->category zaten aynı, gerek yok
        $products = $category->products()
            ->where('is_active', true)
            ->latest()
            ->get();

        // 3) category ve products'ı view'e gönder
        return view('frontend.category', compact('category', 'products'));
    }
}
