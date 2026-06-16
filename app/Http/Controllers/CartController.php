<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Sepet sayfasını gösterir
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('cart.index', compact('cart'));
    }

    // Sepete ürün ekler
    public function add($id)
    {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);

        // Eğer ürün sepette zaten varsa adetini 1 artırıyoruz
        if(isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            // Ürün sepette yoksa yeni ekliyoruz
            $cart[$id] = [
                "name" => $product->name,
                "quantity" => 1,
                "price" => $product->price,
                "image" => $product->image
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Ürün sepete eklendi!');
    }

    // Sepetten ürün siler
    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if(isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Ürün sepetten çıkarıldı!');
    }
    // Alışverişi tamamlar ve sepeti temizler
public function checkout()
{
    $cart = session()->get('cart', []);

    if (empty($cart)) {
        return redirect()->back()->with('error', 'Sepetiniz boş olduğu için alışveriş tamamlanamadı.');
    }

    // İLERİDE BURAYA: Veri tabanına siparişi kaydetme ve stok düşme kodları gelecek.
    
    // Şimdilik sipariş alındı sayıp sepeti uçuruyoruz (temizliyoruz)
    session()->forget('cart');

    return redirect()->route('dashboard')->with('success', 'Siparişiniz başarıyla alındı kirwe! En kısa sürede kapınızda. 🚀');
}
}