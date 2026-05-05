<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Category;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImportProducts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:products';

    /**
     * The description of the console command.
     *
     * @var string
     */
    protected $description = 'Import products from storage/app/products.json into MySQL';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $filePath = storage_path('app/products.json');

        if (!file_exists($filePath)) {
            $this->error("The file {$filePath} does not exist.");
            return 1;
        }

        $jsonContent = file_get_contents($filePath);
        $data = json_decode($jsonContent, true);

        if (!isset($data['products'])) {
            $this->error("Invalid JSON structure: 'products' key not found.");
            return 1;
        }

        $count = 0;
        foreach ($data['products'] as $productData) {
            $this->info("Importing: " . $productData['title']);

            // Create or update product
            $price = isset($productData['variants'][0]['price']) ? $productData['variants'][0]['price'] : 0;
            $compareAtPrice = isset($productData['variants'][0]['compare_at_price']) ? $productData['variants'][0]['compare_at_price'] : null;

            // Create or get category with advanced mapping
            $categoryName = $productData['product_type'];
            $tags = $productData['tags'] ?? [];
            $tagsStr = is_array($tags) ? implode(' ', $tags) : $tags;
            $title = $productData['title'];
            $body = $productData['body_html'];

            if (Str::contains($tagsStr, ['Nouveaux Produits', 'New'], true)) {
                $categoryName = 'Nouveautés';
            } elseif (Str::contains($title . $body . $categoryName, ['Visage', 'Face', 'Soin visage'], true)) {
                $categoryName = 'Visage';
            } elseif (Str::contains($title . $body . $categoryName, ['Maquillage', 'Makeup', 'Lips', 'Mascara', 'Gloss'], true)) {
                $categoryName = 'Maquillage';
            } elseif (Str::contains($title . $body . $categoryName, ['Corps', 'Body', 'Bain'], true)) {
                $categoryName = 'Corps';
            } elseif (Str::contains($title . $body . $categoryName, ['Cheveux', 'Hair'], true)) {
                $categoryName = 'Cheveux';
            } elseif (Str::contains($title . $body . $categoryName, ['Parfum', 'Fragrance'], true)) {
                $categoryName = 'Parfums';
            } elseif (Str::contains($title . $body . $categoryName, ['K-beauty', 'K beauty', 'Korean'], true)) {
                $categoryName = 'K beauty skincare';
            }

            if (empty($categoryName)) {
                $categoryName = 'Autres';
            }

            $category = Category::firstOrCreate([
                'name' => $categoryName,
            ], [
                'slug' => Str::slug($categoryName),
                'is_active' => true,
            ]);
            $categoryId = $category->id;

            $product = Product::updateOrCreate(
                ['shopify_id' => $productData['id']],
                [
                    'name' => $productData['title'],
                    'slug' => $productData['handle'],
                    'description' => $productData['body_html'],
                    'vendor' => $productData['vendor'],
                    'product_type' => $productData['product_type'],
                    'price' => $price,
                    'compare_at_price' => $compareAtPrice,
                    'tags' => $productData['tags'] ?? [],
                    'category_id' => $categoryId,
                    'is_active' => true,
                ]
            );

            // Handle images
            if (isset($productData['images']) && is_array($productData['images'])) {
                // Remove old images first to avoid duplicates or keep simple by position
                $product->images()->delete();

                foreach ($productData['images'] as $img) {
                    ProductImage::create([
                        'product_id' => $product->id,
                        'src' => $img['src'],
                        'position' => $img['position'],
                        'width' => $img['width'],
                        'height' => $img['height'],
                        'alt' => $img['alt'] ?? $product->name,
                    ]);
                }
            }

            $count++;
        }

        $this->info("Successfully imported {$count} products.");
    }
}
