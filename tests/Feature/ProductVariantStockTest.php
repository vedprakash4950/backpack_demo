<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductVariantStockTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_stock_tracks_variant_stock_and_carries_forward_legacy_stock(): void
    {
        $category = Category::create([
            'name' => 'Clothing',
            'slug' => 'clothing',
        ]);

        $product = Product::create([
            'name' => 'T-Shirt',
            'slug' => 't-shirt',
            'category_id' => $category->id,
            'price' => 20,
            'stock' => 12,
            'status' => true,
        ]);

        $firstVariant = ProductVariant::create([
            'product_id' => $product->id,
            'sku' => 'TS-S-BLK',
            'size' => 'S',
            'color' => 'Black',
            'price' => 20,
            'status' => true,
        ]);

        $this->assertSame(12, $firstVariant->fresh()->stock_qty);
        $this->assertSame(12, $product->fresh()->stock);

        $firstVariant->update(['stock_qty' => 7]);
        $this->assertSame(7, $product->fresh()->stock);

        $secondVariant = ProductVariant::create([
            'product_id' => $product->id,
            'sku' => 'TS-M-BLK',
            'size' => 'M',
            'color' => 'Black',
            'price' => 20,
            'stock_qty' => 4,
            'status' => true,
        ]);
        $this->assertSame(11, $product->fresh()->stock);

        $otherProduct = Product::create([
            'name' => 'Hoodie',
            'slug' => 'hoodie',
            'category_id' => $category->id,
            'price' => 40,
            'stock' => 3,
            'status' => true,
        ]);

        $secondVariant->update(['product_id' => $otherProduct->id]);
        $this->assertSame(7, $product->fresh()->stock);
        $this->assertSame(4, $otherProduct->fresh()->stock);

        $product->fresh()->forceFill(['stock' => 99])->save();
        $this->assertSame(7, $product->fresh()->stock);

        $firstVariant->delete();
        $this->assertSame(0, $product->fresh()->stock);
        $this->assertSame(4, $otherProduct->fresh()->stock);

        $secondVariant->delete();
        $this->assertSame(0, $otherProduct->fresh()->stock);
    }
}
