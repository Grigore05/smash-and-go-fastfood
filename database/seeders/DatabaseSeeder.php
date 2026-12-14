<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Utilizatori de test
        User::updateOrCreate(
            ['email' => 'admin@fastfood.md'],
            [
                'name' => 'Admin FastFood',
                'phone' => '+37360000001',
                'role' => 'admin',
                'password' => Hash::make('123qwe123'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'kitchen@fastfood.md'],
            [
                'name' => 'Bucatarie',
                'phone' => '+37360000002',
                'role' => 'kitchen',
                'password' => Hash::make('123qwe123'),
            ]
        );

        // 2. Categorii
        $burgers = Category::create(['name' => 'Burgeri', 'slug' => 'burgeri', 'sort_order' => 1]);
        $pizza = Category::create(['name' => 'Pizza', 'slug' => 'pizza', 'sort_order' => 2]);
        $sides = Category::create(['name' => 'Garnituri & Sosuri', 'slug' => 'garnituri', 'sort_order' => 3]);
        $drinks = Category::create(['name' => 'Băuturi', 'slug' => 'bauturi', 'sort_order' => 4]);

        // 3. Produse + Opțiuni
        $classicBurger = Product::create([
            'category_id' => $burgers->id,
            'name' => 'Classic Smash Burger',
            'slug' => 'classic-smash-burger',
            'description' => 'Carne de vită Black Angus, cheddar maturat, castraveți murați, sos burger.',
            'base_price' => 115.00,
            'is_available' => true,
        ]);

        $classicBurger->options()->createMany([
            ['group_name' => 'Extra Ingrediente', 'name' => 'Dublu Cheddar', 'price_delta' => 18.00, 'is_required' => false],
            ['group_name' => 'Extra Ingrediente', 'name' => 'Bacon Crocant', 'price_delta' => 22.00, 'is_required' => false],
            ['group_name' => 'Extra Ingrediente', 'name' => 'Jalapeño', 'price_delta' => 10.00, 'is_required' => false],
        ]);

        $spicyBurger = Product::create([
            'category_id' => $burgers->id,
            'name' => 'Double Spicy Burger',
            'slug' => 'double-spicy-burger',
            'description' => 'Două chiftele de vită, ardei iute, ceapă caramelizată, sos chipotle.',
            'base_price' => 145.00,
            'is_available' => true,
        ]);

        $spicyBurger->options()->createMany([
            ['group_name' => 'Extra Ingrediente', 'name' => 'Dublu Cheddar', 'price_delta' => 18.00, 'is_required' => false],
            ['group_name' => 'Extra Ingrediente', 'name' => 'Ou prăjit', 'price_delta' => 15.00, 'is_required' => false],
        ]);

        $margherita = Product::create([
            'category_id' => $pizza->id,
            'name' => 'Pizza Margherita',
            'slug' => 'pizza-margherita',
            'description' => 'Sos de roșii San Marzano, mozzarella fior di latte, busuioc proaspăt.',
            'base_price' => 120.00,
            'is_available' => true,
        ]);

        $margherita->options()->createMany([
            ['group_name' => 'Mărime', 'name' => 'Medie (30 cm)', 'price_delta' => 0.00, 'is_required' => true],
            ['group_name' => 'Mărime', 'name' => 'Mare (40 cm)', 'price_delta' => 45.00, 'is_required' => true],
            ['group_name' => 'Sosuri Margine', 'name' => 'Sos Usturoi', 'price_delta' => 12.00, 'is_required' => false],
        ]);

        $diavola = Product::create([
            'category_id' => $pizza->id,
            'name' => 'Pizza Diavola',
            'slug' => 'pizza-diavola',
            'description' => 'Salam picant ventricina, mozzarella, sos de roșii, fulgi chili.',
            'base_price' => 150.00,
            'is_available' => true,
        ]);

        $diavola->options()->createMany([
            ['group_name' => 'Mărime', 'name' => 'Medie (30 cm)', 'price_delta' => 0.00, 'is_required' => true],
            ['group_name' => 'Mărime', 'name' => 'Mare (40 cm)', 'price_delta' => 50.00, 'is_required' => true],
        ]);

        Product::create([
            'category_id' => $sides->id,
            'name' => 'Cartofi Prăjiți cu Parmezan și Usturoi',
            'slug' => 'cartofi-parmezan-usturoi',
            'description' => 'Porție 200g cartofi crocanți, parmezan ras, pătrunjel și usturoi.',
            'base_price' => 55.00,
            'is_available' => true,
        ]);

        Product::create([
            'category_id' => $drinks->id,
            'name' => 'Coca-Cola 0.5L',
            'slug' => 'coca-cola-05',
            'description' => 'Băutură răcoritoare carbogazoasă la doză/sticlă rece.',
            'base_price' => 28.00,
            'is_available' => true,
        ]);
    }
}