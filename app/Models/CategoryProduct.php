<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class CategoryProduct extends Model
{
    use HasFactory, HasSlug;
    //
    protected $fillable = ['Categoryname','slug', 'created_at', 'updated_at', 'brand_product_id'];

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function getSlugOptions() : SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('Categoryname')
            ->saveSlugsTo('slug');
    }

    public function brandProduct()
    {
        return $this->belongsTo(BrandProduct::class);
    }
}
