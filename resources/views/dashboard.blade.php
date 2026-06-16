<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                🛒 {{ __('MetMarket Keyifli Alışverişler Diler!') }}
            </h2>
            <a href="{{ route('cart.index') }}" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded-lg shadow-sm transition">
                <span>Sepetim 🛒</span>
                @if(session('cart'))
                    <span class="bg-red-500 text-white text-xs w-5 h-5 rounded-full flex items-center justify-center font-extrabold">
                        {{ count(session('cart')) }}
                    </span>
                @endif
            </a>
        </div>
    </x-slot>


    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(session('success'))
                <div class="mb-6 p-4 bg-emerald-100 border-l-4 border-emerald-500 text-emerald-800 rounded-r-lg shadow-sm font-semibold flex items-center gap-2">
                    <span>🎉</span> {{ session('success') }}
                </div>
            @endif
            
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 bg-gradient-to-r from-emerald-500 to-green-600 text-white">
                    <h3 class="text-2xl font-bold">Hoş geldin, {{ Auth::user()->name }}!</h3>
                    <p class="text-emerald-100 text-sm mt-1">MetMarket güvencesiyle reyondaki taptaze ürünler kapına gelmeye hazır.</p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h4 class="text-lg font-bold text-gray-700 mb-6 border-b pb-3">Reyondaki Ürünler</h4>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                    @foreach($products as $product)
                        <div class="border border-gray-200 rounded-xl p-4 flex flex-col justify-between hover:shadow-md transition bg-gray-50">
                            <div>
                                <div class="w-full h-32 bg-gray-200 rounded-lg flex items-center justify-center text-gray-400 text-sm mb-3">
                                    📸 Görsel Hazırlanıyor
                                </div>
                                
                                <span class="inline-block px-2 py-0.5 text-xs font-semibold text-emerald-700 bg-emerald-100 rounded-full">
                                    {{ $product->category->name }}
                                </span>
                                
                                <h5 class="text-base font-bold text-gray-800 mt-2">{{ $product->name }}</h5>
                                <p class="text-xs text-gray-500 mt-1 line-clamp-2">{{ $product->description }}</p>
                            </div>

                            <div class="mt-4 pt-3 border-t border-gray-200">
                                <div class="flex justify-between items-center mb-3">
                                    <span class="text-lg font-black text-gray-900">{{ number_format($product->price, 2) }} TL</span>
                                    <span class="text-xs text-gray-400">Stok: {{ $product->stock }}</span>
                                </div>
                                
                                <a href="{{ route('cart.add', $product->id) }}" class="block w-full text-center bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold py-2.5 px-4 rounded-lg shadow transition">
                                    ➕ Sepete Ekle
                                </a >
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</x-app-layout>