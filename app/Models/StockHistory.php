<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockHistory extends Model
{
    //
    protected $fillable = [
        'quantity_change',
        'cost',
        'transaction_type',
        'changed_at',
        'product_id'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
