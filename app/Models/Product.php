<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;
use Laravel\Scout\Searchable;
class Product extends Model
{
    use HasFactory, Searchable;
    //
    protected $table = 'products';
    protected $fillable = [
        'name',
        'quantity',
        'price',
        'inStock',
        'published',
        'brand_product_id',
        'category_product_id',
        'created_by',
        'updated_by',
    ];

    public function toSearchableArray()
    {
        return [
            'name' => $this->name,
            'quantity' => $this->quantity,
            'price' => $this->price,
            'inStock' => $this->inStock,
            'published' => $this->published,
            'brand_product_id' => $this->brand_product_id,
            'category_product_id' => $this->category_product_id,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
        ];
    }

    public function searchableAs()
    {
        return 'products_index';
    }

    public function brandProduct()
    {
        return $this->belongsTo(BrandProduct::class);
    }


    public function categoryProduct()
    {
        return $this->belongsTo(CategoryProduct::class);
    }

    public function stockIns()
    {
        return $this->hasMany(StockIn::class);
    }

    public function productImage ()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function stockOut()
    {
        return $this->hasMany(StockOut::class);
    }

    public function stockHistory()
    {
        return $this->hasMany(StockHistory::class);
    }


}
