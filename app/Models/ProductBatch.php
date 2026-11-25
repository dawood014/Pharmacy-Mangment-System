<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductBatch extends Model
{
    protected $fillable = [
        "product_id", "batch_no", "expired_date", "qty",
        "supplier_id", "purchase_id", "manufactured_date", "purchase_cost",
        "retail_price", "wholesale_price", "mrp", "bonus_qty", "damaged_qty",
        "returned_qty", "warehouse_id", "status", "recalled_at", "quarantined_at", "notes",
    ];

    protected $casts = [
        'expired_date' => 'date',
        'manufactured_date' => 'date',
        'recalled_at' => 'datetime',
        'quarantined_at' => 'datetime',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function scopeSellable($query)
    {
        return $query->whereIn('status', config('pharmacy.sellable_batch_statuses', ['active']))
            ->where('expired_date', '>=', now()->toDateString())
            ->where('qty', '>', 0);
    }
}
