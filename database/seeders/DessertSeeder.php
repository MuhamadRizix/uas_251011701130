<?php

namespace Database\Seeders;

use App\Models\Dessert;
use Illuminate\Database\Seeder;

class DessertSeeder extends Seeder
{
    public function run(): void
    {
        $desserts = [
            [
                'gambar' => 'desserts/chocolate-cake.jpg',
                'nama_dessert' => 'Chocolate Cake',
                'komposisi' => 'Cokelat, tepung, telur, gula, mentega',
                'harga' => 25000,
                'kategori' => 'Cake',
            ],
            [
                'gambar' => 'desserts/strawberry-pudding.jpg',
                'nama_dessert' => 'Strawberry Pudding',
                'komposisi' => 'Susu, strawberry, gelatin, gula',
                'harga' => 15000,
                'kategori' => 'Pudding',
            ],
            [
                'gambar' => 'desserts/vanilla-ice-cream.jpg',
                'nama_dessert' => 'Vanilla Ice Cream',
                'komposisi' => 'Susu, krim, vanilla, gula',
                'harga' => 12000,
                'kategori' => 'Ice Cream',
            ],
            [
                'gambar' => 'desserts/donut.jpg',
                'nama_dessert' => 'Chocolate Donut',
                'komposisi' => 'Tepung, cokelat, telur, gula',
                'harga' => 10000,
                'kategori' => 'Donut',
            ],
            [
                'gambar' => 'desserts/cheesecake.jpg',
                'nama_dessert' => 'Cheesecake',
                'komposisi' => 'Cream cheese, biskuit, gula, telur',
                'harga' => 30000,
                'kategori' => 'Cake',
            ],
            [
                'gambar' => 'desserts/macaron.jpg',
                'nama_dessert' => 'Macaron',
                'komposisi' => 'Almond, putih telur, gula',
                'harga' => 18000,
                'kategori' => 'Cookies',
            ],
        ];

        foreach ($desserts as $dessert) {
            Dessert::updateOrCreate(
                ['nama_dessert' => $dessert['nama_dessert']],
                $dessert
            );
        }
    }
}
