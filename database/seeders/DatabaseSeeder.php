<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Product;
use App\Models\StockLog;
use App\Models\User;
use App\Support\BreworaCache;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@brewora.test'],
            [
                'name' => 'Admin Brewora',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        $categories = [
            'Coffee' => 'Racikan kopi espresso-based dan manual brew berbahan biji arabika pilihan.',
            'Non-Coffee' => 'Minuman creamy dan cokelat artisan tanpa kafein untuk setiap suasana.',
            'Tea' => 'Seduhan teh premium dengan infusi buah segar dan aroma botani.',
            'Food' => 'Roti panggang hangat dan pastry gurih pendamping kopi harian.',
            'Dessert' => 'Kue artisan dan kudapan manis buatan dapur Brewora.',
        ];

        $categoryMap = [];
        foreach ($categories as $name => $description) {
            $categoryMap[$name] = Category::updateOrCreate(
                ['name' => $name],
                ['description' => $description]
            );
        }

        $products = [
            ['name' => 'Espresso', 'category' => 'Coffee', 'price' => 22000, 'status' => 'available', 'description' => 'Ekstraksi ganda biji arabika Gayo dengan crema tebal dan aftertaste karamel.'],
            ['name' => 'Americano', 'category' => 'Coffee', 'price' => 25000, 'status' => 'available', 'description' => 'Double shot espresso yang dipadukan dengan air mineral hangat maupun dingin.'],
            ['name' => 'Cafe Latte', 'category' => 'Coffee', 'price' => 32000, 'status' => 'available', 'description' => 'Espresso lembut berpadu susu segar bertekstur silky microfoam.'],
            ['name' => 'Cappuccino', 'category' => 'Coffee', 'price' => 32000, 'status' => 'available', 'description' => 'Keseimbangan klasik espresso, steamed milk, dan foam tebal hangat.'],
            ['name' => 'Caramel Macchiato', 'category' => 'Coffee', 'price' => 38000, 'status' => 'available', 'description' => 'Susu vanilla dengan espresso dan saus karamel panggang racikan khas.'],
            ['name' => 'Cold Brew Citrus', 'category' => 'Coffee', 'price' => 35000, 'status' => 'unavailable', 'description' => 'Seduhan dingin 16 jam dengan sentuhan kulit jeruk segar musiman.'],
            ['name' => 'Matcha Latte', 'category' => 'Non-Coffee', 'price' => 36000, 'status' => 'available', 'description' => 'Bubuk matcha Uji Jepang autentik berpadu susu segar yang lembut.'],
            ['name' => 'Chocolate Milk', 'category' => 'Non-Coffee', 'price' => 30000, 'status' => 'available', 'description' => 'Dark cocoa Belgia pekat dan susu segar hangat atau es.'],
            ['name' => 'Strawberry Tea', 'category' => 'Tea', 'price' => 28000, 'status' => 'available', 'description' => 'Teh hitam pilihan dengan puree stroberi segar yang menyegarkan.'],
            ['name' => 'Butter Croissant', 'category' => 'Food', 'price' => 29000, 'status' => 'available', 'description' => 'Pastry berlapis renyah dengan mentega Prancis panggang setiap pagi.'],
            ['name' => 'Chocolate Brownies', 'category' => 'Dessert', 'price' => 32000, 'status' => 'available', 'description' => 'Brownies fudgy bertekstur lembap dengan taburan cokelat chip panggang.'],
            ['name' => 'Tiramisu Slice', 'category' => 'Dessert', 'price' => 42000, 'status' => 'unavailable', 'description' => 'Dessert berlapis mascarpone lembut dan biskuit rendam espresso.'],
        ];

        foreach ($products as $item) {
            Product::updateOrCreate(
                ['name' => $item['name']],
                [
                    'category_id' => $categoryMap[$item['category']]->id,
                    'price' => $item['price'],
                    'description' => $item['description'],
                    'status' => $item['status'],
                ]
            );
        }

        $ingredients = [
            ['name' => 'Coffee Beans', 'category' => 'Coffee & Beans', 'stock' => 24, 'unit' => 'kilogram', 'price' => 245000, 'status' => 'available', 'description' => 'Biji kopi arabika single-origin roast medium untuk espresso dan pour-over.'],
            ['name' => 'Fresh Milk', 'category' => 'Dairy & Milk', 'stock' => 36, 'unit' => 'liter', 'price' => 24000, 'status' => 'available', 'description' => 'Susu segar pasteurisasi khusus barista dengan tekstur foam stabil.'],
            ['name' => 'Oat Milk', 'category' => 'Dairy & Milk', 'stock' => 7, 'unit' => 'liter', 'price' => 48000, 'status' => 'available', 'description' => 'Susu oat barista nabati untuk menu non-dairy latte.'],
            ['name' => 'Matcha Powder', 'category' => 'Powder & Tea', 'stock' => 5, 'unit' => 'kilogram', 'price' => 420000, 'status' => 'available', 'description' => 'Bubuk teh hijau Uji ceremonial grade tanpa pemanis tambahan.'],
            ['name' => 'Chocolate Powder', 'category' => 'Powder & Tea', 'stock' => 14, 'unit' => 'kilogram', 'price' => 165000, 'status' => 'available', 'description' => 'Bubuk cokelat murni kadar lemak kakao tinggi untuk minuman panas dan dingin.'],
            ['name' => 'Caramel Syrup', 'category' => 'Syrup & Sweetener', 'stock' => 9, 'unit' => 'liter', 'price' => 135000, 'status' => 'available', 'description' => 'Sirup karamel premium untuk macchiato dan signature latte.'],
            ['name' => 'Vanilla Syrup', 'category' => 'Syrup & Sweetener', 'stock' => 16, 'unit' => 'liter', 'price' => 130000, 'status' => 'available', 'description' => 'Sirup vanilla Madagascar aromatik untuk kopi dan minuman susu.'],
            ['name' => 'Brown Sugar', 'category' => 'Syrup & Sweetener', 'stock' => 18, 'unit' => 'kilogram', 'price' => 32000, 'status' => 'available', 'description' => 'Gula aren organik lembut untuk racikan kopi susu gula aren.'],
            ['name' => 'Whipped Cream', 'category' => 'Topping & Ice', 'stock' => 4, 'unit' => 'pcs', 'price' => 58000, 'status' => 'available', 'description' => 'Krim kocok kaleng siap pakai untuk topping minuman cokelat dan dessert.'],
            ['name' => 'Ice Cubes', 'category' => 'Topping & Ice', 'stock' => 45, 'unit' => 'kilogram', 'price' => 10000, 'status' => 'available', 'description' => 'Es batu kristal food-grade bening untuk minuman dingin.'],
            ['name' => 'Hazelnut Syrup', 'category' => 'Syrup & Sweetener', 'stock' => 0, 'unit' => 'liter', 'price' => 140000, 'status' => 'unavailable', 'description' => 'Sirup kacang hazelnut panggang untuk varian seasonal latte.'],
            ['name' => 'Earl Grey Leaves', 'category' => 'Powder & Tea', 'stock' => 800, 'unit' => 'gram', 'price' => 950, 'status' => 'available', 'description' => 'Daun teh hitam bergamot aromatik untuk seduhan teh hangat.'],
        ];

        foreach ($ingredients as $item) {
            $ingredient = Ingredient::updateOrCreate(
                ['name' => $item['name']],
                [
                    'category' => $item['category'],
                    'stock' => $item['stock'],
                    'unit' => $item['unit'],
                    'price' => $item['price'],
                    'description' => $item['description'],
                    'status' => $item['status'],
                ]
            );

            if ($ingredient->stockLogs()->count() === 0 && $item['stock'] > 0) {
                StockLog::create([
                    'ingredient_id' => $ingredient->id,
                    'type' => 'in',
                    'quantity' => $item['stock'],
                    'description' => 'Stok awal inventaris Brewora',
                ]);
            }
        }

        BreworaCache::forgetAll();
    }
}
