<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicineRecall extends Model
{
    protected $fillable = [
        'product_batch_id', 'reason', 'initiated_by', 'recalled_at', 'notes',
    ];

    protected $casts = [
        'recalled_at' => 'datetime',
    ];

    public function batch()
    {
        return $this->belongsTo(ProductBatch::class, 'product_batch_id');
    }
}