<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Bir tane test Admin hesabi olusturalim
        User::create([
            'name' => 'Metin Admin',
            'email' => 'admin@metmarket.com',
            'password' => Hash::make('password'), // Giris sifren: password
            'role' => 'admin',
        ]);

        // 2. Bir tane de normal müsteri hesabi olusturalim
        User::create([
            'name' => 'Metin Müsteri',
            'email' => 'user@metmarket.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        // 3. Test Kategorileri Olusturalim
        $meyve = Category::create(['name' => 'Meyve & Sebze', 'slug' => Str::slug('Meyve & Sebze')]);
        $atistirmalik = Category::create(['name' => 'Atistirmalik', 'slug' => Str::slug('Atistirmalik')]);

        // 4. Test Ürünleri Olusturalim
        Product::create([
            'category_id' => $meyve->id,
            'name' => 'Amasya Elmasi',
            'description' => 'Citir Citir taze elma',
            'price' => 45.00,
            'stock' => 100
        ]);

        Product::create([
            'category_id' => $atistirmalik->id,
            'name' => 'Cikolatali Gofret',
            'description' => 'Gofret denince akla gelen',
            'price' => 12.50,
            'stock' => 250
        ]);
    }
}