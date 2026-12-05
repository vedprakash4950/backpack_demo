<?php

namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use CrudTrait;

    protected $fillable = ['name', 'slug', 'description', 'category_id', 'price', 'stock', 'image', 'status'];

    protected static function booted(): void
    {
        static::saving(function (Product $product): void {
            if ($product->exists && $product->variants()->exists()) {
                $product->stock = (int) $product->variants()->sum('stock_qty');
            }
        });
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function collections()
    {
        return $this->belongsToMany(Collection::class)
            ->withPivot('sort_order')
            ->withTimestamps();
    }
}
