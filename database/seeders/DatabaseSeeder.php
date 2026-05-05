<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'is_admin' => true,
        ]);

        User::factory()->create([
            'name' => 'Test Client',
            'email' => 'client@example.com',
            'password' => bcrypt('password'),
            'is_admin' => false,
        ]);

        $categories = [
            ['name' => 'Serums', 'slug' => 'serums'],
            ['name' => 'Soins des cheveux', 'slug' => 'soins-des-cheveux'],
            ['name' => 'Toniques', 'slug' => 'toniques'],
            ['name' => 'Skincare', 'slug' => 'skincare'],
            ['name' => 'Dental Care', 'slug' => 'dental-care'],
            ['name' => 'Protection Solaire', 'slug' => 'protection-solaire'],
            ['name' => 'Maquillage', 'slug' => 'maquillage'],
            ['name' => 'Parfums', 'slug' => 'parfums'],
        ];

        $categoryModels = [];
        foreach ($categories as $cat) {
            $categoryModels[$cat['slug']] = \App\Models\Category::create($cat);
        }

        \App\Models\Product::create([
            'name' => 'Amber Wood',
            'brand' => 'Luxury Oud',
            'scent_notes' => 'Oud, Rose, Amber',
            'price' => 1200.00,
            'stock' => 50,
            'category_id' => $categoryModels['parfums']->id,
            'images' => ['https://images.unsplash.com/photo-1594035910387-fea47794261f?auto=format&fit=crop&w=600&q=80'],
        ]);

        \App\Models\Product::create([
            'name' => 'CeraVe Hydrating Cleanser',
            'brand' => 'CeraVe',
            'scent_notes' => 'Fragrance-free',
            'price' => 150.00,
            'stock' => 100,
            'category_id' => $categoryModels['skincare']->id,
            'images' => ['https://images.unsplash.com/photo-1556228578-0d85b1a4d571?auto=format&fit=crop&w=600&q=80'],
        ]);

        \App\Models\Product::create([
            'name' => 'Vitamin C Serum',
            'brand' => 'SkinCeuticals',
            'scent_notes' => 'Citrus',
            'price' => 850.00,
            'stock' => 40,
            'category_id' => $categoryModels['serums']->id,
            'images' => ['https://images.unsplash.com/photo-1620916566398-39f1143ab7be?auto=format&fit=crop&w=600&q=80'],
        ]);
        
        \App\Models\Product::create([
            'name' => 'Red Velvet Lipstick',
            'brand' => 'La Fera',
            'scent_notes' => 'None',
            'price' => 50.00,
            'stock' => 200,
            'category_id' => $categoryModels['maquillage']->id,
            'images' => ['https://images.unsplash.com/photo-1586495777744-4413f21062fa?auto=format&fit=crop&w=600&q=80'],
        ]);
    }
}
