<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaleBatchAllocation extends Model
{
    protected $fillable = [
        'sale_id', 'product_id', 'product_batch_id', 'quantity', 'unit_price', 'batch_cost',
    ];

    public function batch()
    {
        return $this->belongsTo(ProductBatch::class, 'product_batch_id');
    }
}