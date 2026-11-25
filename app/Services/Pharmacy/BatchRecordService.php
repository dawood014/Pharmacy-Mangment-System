<?php

namespace App\Services\Pharmacy;

use App\Models\ProductBatch;

class BatchRecordService
{
    public function upsertFromPurchase(
        int $productId,
        string $batchNo,
        string $expiredDate,
        float $quantity,
        array $meta = []
    ): ProductBatch {
        $batch = ProductBatch::query()->where([
            ['product_id', $productId],
            ['batch_no', $batchNo],
        ])->first();

        if ($batch) {
            $batch->expired_date = $expiredDate;
            $batch->qty = ($batch->qty ?? 0) + $quantity;
            $batch->status = $batch->status ?: 'active';
            $this->applyMeta($batch, $meta);
            $batch->save();
            return $batch;
        }

        return ProductBatch::create(array_merge([
            'product_id' => $productId,
            'batch_no' => $batchNo,
            'expired_date' => $expiredDate,
            'qty' => $quantity,
            'status' => 'active',
        ], $this->metaToColumns($meta)));
    }

    protected function applyMeta(ProductBatch $batch, array $meta): void
    {
        foreach ($this->metaToColumns($meta) as $key => $value) {
            if ($value !== null) {
                $batch->{$key} = $value;
            }
        }
    }

    protected function metaToColumns(array $meta): array
    {
        $allowed = [
            'supplier_id', 'purchase_id', 'manufactured_date', 'purchase_cost',
            'retail_price', 'wholesale_price', 'mrp', 'bonus_qty', 'warehouse_id', 'notes',
        ];

        return array_intersect_key($meta, array_flip($allowed));
    }
}