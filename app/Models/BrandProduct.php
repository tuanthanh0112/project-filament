<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BrandProduct extends Model
{
    //
    protected $fillable = ['brand_name','slug','created_at', 'updated_at'];

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function categoryProduct()
    {
        return $this->hasMany(CategoryProduct::class);
    }
}
