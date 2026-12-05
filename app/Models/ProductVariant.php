<?php

namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ProductVariant extends Model
{
    use CrudTrait;

    protected $casts = [
        'price' => 'decimal:2',
        'stock_qty' => 'integer',
        'status' => 'boolean',
    ];

    protected $fillable = [
        'product_id',
        'sku',
        'size',
        'color',
        'price',
        'stock_qty',
        'status',
    ];

    protected static function booted(): void
    {
        static::creating(function (ProductVariant $variant): void {
            if ($variant->stock_qty !== null) {
                return;
            }

            $product = Product::query()->find($variant->product_id);
            $variant->stock_qty = $product && !$product->variants()->exists()
                ? (int) $product->stock
                : 0;
        });

        static::saved(function (ProductVariant $variant): void {
            $currentProductId = (int) $variant->product_id;
            $previousProductId = (int) $variant->getOriginal('product_id');

            if ($previousProductId && $previousProductId !== $currentProductId) {
                static::syncProductStock($previousProductId);
            }

            static::syncProductStock($currentProductId);
        });

        static::deleted(function (ProductVariant $variant): void {
            static::syncProductStock((int) $variant->product_id);
        });
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    private static function syncProductStock(int $productId): void
    {
        if ($productId < 1) {
            return;
        }

        DB::transaction(function () use ($productId): void {
            $product = Product::query()->lockForUpdate()->find($productId);

            if (!$product) {
                return;
            }

            $stock = (int) static::query()
                ->where('product_id', $productId)
                ->sum('stock_qty');

            $product->forceFill(['stock' => $stock])->saveQuietly();
        });
    }
}
