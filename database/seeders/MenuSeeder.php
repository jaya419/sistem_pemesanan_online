<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Menu;
use Illuminate\Support\Str;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $menus = [
            // PASTA SERIES
            [
                'name' => 'Pasta Carbonara',
                'description' => 'Pasta dengan saus krim keju, smoked beef, dan jamur',
                'price' => 35000,
                'category' => 'makanan',
                'is_available' => true,
                'image' => 'images/pasta-carbonara.jpeg',
            ],
            [
                'name' => 'Pasta Bolognese',
                'description' => 'Pasta dengan saus daging sapi cincang dan tomat segar',
                'price' => 32000,
                'category' => 'makanan',
                'is_available' => true,
                'image' => 'images/Pasta_Bolognese.jpeg',
            ],
            [
                'name' => 'Pasta Aglio Olio',
                'description' => 'Pasta dengan bawang putih, cabai, dan minyak zaitun',
                'price' => 30000,
                'category' => 'makanan',
                'is_available' => true,
                'image' => 'images/Pasta_Aglio_Olio.jpeg',
            ],

            // BANANA SERIES
            [
                'name' => 'Banana Roll (Tomato)',
                'description' => 'Pisang gulung dengan topping saus tomat spesial',
                'price' => 18000,
                'category' => 'makanan',
                'is_available' => true,
                'image' => 'images/Banana_Roll_(Tomato).jpeg',
            ],
            [
                'name' => 'Banana Roll (Coconut)',
                'description' => 'Pisang gulung dengan taburan kelapa parut',
                'price' => 18000,
                'category' => 'makanan',
                'is_available' => true,
                'image' => 'images/Banana_Roll_(Coconut).jpeg',
            ],
            [
                'name' => 'Banana Roll (Mango)',
                'description' => 'Pisang gulung dengan saus mangga segar',
                'price' => 20000,
                'category' => 'makanan',
                'is_available' => true,
                'image' => 'images/Banana_Roll_(Mango).jpeg',
            ],
            [
                'name' => 'Banana Roll (Strawberry)',
                'description' => 'Pisang gulung dengan topping strawberry',
                'price' => 20000,
                'category' => 'makanan',
                'is_available' => true,
                'image' => 'images/Banana_Roll_(Strawberry).jpeg',
            ],

            // APPETIZER
            [
                'name' => 'Burger Salami',
                'description' => 'Burger dengan isian salami, keju, dan sayuran segar',
                'price' => 25000,
                'category' => 'makanan',
                'is_available' => true,
                'image' => 'images/Burger_Salami.jpeg',
            ],

            // images
            [
                'name' => 'Rice Bowl',
                'description' => 'Nasi dengan topping pilihan dan sayuran',
                'price' => 28000,
                'category' => 'makanan',
                'is_available' => true,
                'image' => 'images/Rice_Bowl.jpeg',
            ],

            [
                'name' => 'Nasi Goreng',
                'description' => 'Nasi goreng spesial dengan telur dan kerupuk',
                'price' => 25000,
                'category' => 'makanan',
                'is_available' => true,
                'image' => 'images/Nasi_Goreng.jpeg',
            ],

            [
                'name' => 'Indomie Kuah',
                'description' => 'Indomie kuah spesial dengan topping',
                'price' => 18000,
                'category' => 'makanan',
                'is_available' => true,
                'image' => 'images/Indomie_Kuah.jpeg',
            ],

            [
                'name' => 'Matcha',
                'description' => 'Minuman teh hijau yang manis',
                'price' => 28000,
                'category' => 'minuman',
                'is_available' => true,
                'image' => 'images/Mactha.jpeg',
            ],

            [
                'name' => 'Espresso',
                'description' => 'Ekstrak kopi hitam',
                'price' => 25000,
                'category' => 'minuman',
                'is_available' => true,
                'image' => 'images/Espresso.jpeg',
            ],
        ];

        // Insert data ke database
        foreach ($menus as $menu) {
            Menu::create($menu);
        }

        // Alternatif: menggunakan insert untuk multiple records
        // Menu::insert($menus);
    }
}