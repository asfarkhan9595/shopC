<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
    'title',
    'slug',
    'description',
    'short_description',
    'shipping_returns',
    'related_products',
    'price',
    'compare_price',
    'sku',
    'barcode',
    'track_qty',
    'qty',
    'status',
    'category_id',
    'sub_category_id',
    'brand_id',
    'is_featured'
];
    use HasFactory;

    public function product_images() {
        return $this->hasMany(ProductImage::class);
    }
}
