<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockOut extends Model
{
    use HasFactory;
    //
    protected $fillable = [
        'quantity',
        'selling_price',
        'sold_at',
        'product_id'
    ];


    public function product()
    {
        return $this->belongsTo(Product::class);
    }

}
