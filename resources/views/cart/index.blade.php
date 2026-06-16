<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Alışveriş Sepetim') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                @if(session('success'))
                    <div class="mb-4 p-4 bg-emerald-100 text-emerald-800 rounded-lg">
                        {{ session('success') }}
                    </div>
                @endif

                @if(empty($cart))
                    <div class="text-center py-8">
                        <p class="text-gray-500 text-lg mb-4">Sepetiniz henüz boş. Biraz taze meyve sebze eklemeye ne dersiniz?</p>
                        <a href="{{ route('dashboard') }}" class="inline-block bg-emerald-600 text-white px-6 py-2 rounded-lg hover:bg-emerald-700">
                            Alışverişe Dön
                        </a>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b bg-gray-50 text-gray-600 uppercase text-sm">
                                    <th class="p-4">Ürün</th>
                                    <th class="p-4">Fiyat</th>
                                    <th class="p-4">Adet</th>
                                    <th class="p-4">Toplam</th>
                                    <th class="p-4">İşlem</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $total = 0; @endphp
                                @foreach($cart as $id => $details)
                                    @php $total += $details['price'] * $details['quantity']; @endphp
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="p-4 flex items-center gap-4">
                                            <span class="text-2xl">🍏</span>
                                            <span class="font-medium text-gray-800">{{ $details['name'] }}</span>
                                        </td>
                                        <td class="p-4 text-gray-600">{{ $details['price'] }} TL</td>
                                        <td class="p-4 font-semibold">{{ $details['quantity'] }} adet</td>
                                        <td class="p-4 text-emerald-600 font-bold">{{ $details['price'] * $details['quantity'] }} TL</td>
                                        <td class="p-4">
                                            <a href="{{ route('cart.remove', $id) }}" class="text-red-500 hover:text-red-700 text-sm font-semibold">
                                                Kaldır ❌
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-8 flex flex-col items-end gap-4">
                        <div class="text-xl font-bold text-gray-800">
                            Genel Toplam: <span class="text-emerald-600">{{ $total }} TL</span>
                        </div>
                       <a href="{{ route('cart.checkout') }}" class="bg-emerald-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-emerald-700 shadow-md transition inline-block">
    Alışverişi Tamamla 
</a>
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>