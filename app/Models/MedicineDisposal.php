<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicineDisposal extends Model
{
    protected $fillable = [
        'product_batch_id', 'quantity', 'financial_value', 'method', 'approved_by', 'notes',
    ];

    public function batch()
    {
        return $this->belongsTo(ProductBatch::class, 'product_batch_id');
    }
}