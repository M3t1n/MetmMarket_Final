<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Yeni Ürün Ekleme Paneli
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-100 min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <form action="{{ route('admin.products.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <!-- Ürün Adı -->
                    <div>
                        <label class="block text-sm font-medium text-gray-750">Ürün Adı</label>
                        <input type="text" name="name" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-505 focus:ring-emerald-505">
                    </div>

                    <!-- Açıklama -->
                    <div>
                        <label class="block text-sm font-medium text-gray-750">Ürün Açıklaması</label>
                        <textarea name="description" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-505 focus:ring-emerald-505"></textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <!-- Fiyat -->
                        <div>
                            <label class="block text-sm font-medium text-gray-750">Fiyat (TL)</label>
                            <input type="number" step="0.01" name="price" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-505 focus:ring-emerald-505">
                        </div>

                        <!-- Stok -->
                        <div>
                            <label class="block text-sm font-medium text-gray-750">Stok Adedi</label>
                            <input type="number" name="stock" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-505 focus:ring-emerald-505">
                        </div>

                        <!-- Kategori (Geçici olarak statik id) -->
                        <div>
                            <label class="block text-sm font-medium text-gray-750">Kategori ID</label>
                            <input type="number" name="category_id" value="1" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-505 focus:ring-emerald-505">
                        </div>
                    </div>

                    <!-- Butonlar -->
                    <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
                        <a href="{{ route('dashboard') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50">İptal</a>
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-emerald-600 border border-transparent rounded-md shadow-sm hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500">Ürünü Kaydet</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>