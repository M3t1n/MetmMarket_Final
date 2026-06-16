<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Ürün ekleme formunu gösterir
    public function create()
    {
        return view('admin.products.create');
    }

    // Formdan gelen verileri veri tabanına kaydeder
    public function store(Request $request)
    {
        // Form verilerini doğruluyoruz
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|integer' // Şimdilik elle id alıyoruz
        ]);

        // Ürünü oluştur
        Product::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'category_id' => $request->category_id,
        ]);

        // İşlem bitince başarı mesajıyla geri gönder
        return redirect()->route('dashboard')->with('success', 'Ürün başarıyla sisteme eklenmiştir.');
    }
}