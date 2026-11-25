<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BatchStockMovement extends Model
{
    protected $fillable = [
        'product_batch_id', 'product_id', 'warehouse_id', 'movement_type', 'quantity',
        'quantity_after', 'reference_type', 'reference_id', 'user_id', 'notes',
    ];

    public function batch()
    {
        return $this->belongsTo(ProductBatch::class, 'product_batch_id');
    }
}