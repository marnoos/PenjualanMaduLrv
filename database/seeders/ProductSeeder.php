<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Raw Forest Baduy Honey',
                'nectar_source' => 'Wild Odeng',
                'description' => 'Harvested from the deep forests of Baduy, this honey carries a complex floral note with a hint of woody undertones. Rich in antioxidants and completely unprocessed.',
                'price' => 185000,
                'weight' => '350g',
                'stock' => 15,
                'image_url' => 'https://images.unsplash.com/photo-1587049352846-4a222e784d38?q=80&w=600'
            ],
            [
                'name' => 'Blossom Akasia Honey',
                'nectar_source' => 'Acacia Carpa',
                'description' => 'A clear, light-amber honey with a smooth, sweet profile. Perfect for daily consumption, tea pairings, or as a natural morning sweetener.',
                'price' => 145000,
                'weight' => '500g',
                'stock' => 20,
                'image_url' => 'https://images.unsplash.com/photo-1608686207856-001b95cf60ca?q=80&w=600'
            ]
        ];
        foreach ($products as $item) {
            $item['slug'] = Str::slug($item['name']);
            Product::create($item);
        }
    }
}
