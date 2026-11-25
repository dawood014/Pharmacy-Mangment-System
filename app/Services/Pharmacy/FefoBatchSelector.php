<?php

namespace App\Services\Pharmacy;

use App\Models\Product_Warehouse;
use App\Models\ProductBatch;
use Illuminate\Support\Collection;

class FefoBatchSelector
{
    public function __construct(
        protected BatchGuard $batchGuard
    ) {
    }

    /**
     * Default sellable batch row for POS (earliest expiry first).
     */
    public function defaultWarehouseRow(int $productId, int $warehouseId): ?array
    {
        $batches = ProductBatch::query()
            ->where('product_id', $productId)
            ->whereIn('status', config('pharmacy.sellable_batch_statuses', ['active']))
            ->where('expired_date', '>=', now()->toDateString())
            ->orderBy('expired_date')
            ->orderBy('id')
            ->get();

        foreach ($batches as $batch) {
            if (!$this->batchGuard->isSellable($batch)) {
                continue;
            }

            $row = Product_Warehouse::query()
                ->where('product_id', $productId)
                ->where('warehouse_id', $warehouseId)
                ->where('product_batch_id', $batch->id)
                ->where('qty', '>', 0)
                ->first();

            if ($row) {
                return [
                    'product_warehouse' => $row,
                    'batch' => $batch,
                ];
            }
        }

        return null;
    }

    /**
     * Allocate quantity across batches (FEFO); returns list of {batch_id, qty}.
     */
    public function allocateQuantity(int $productId, int $warehouseId, float $requestedQty): array
    {
        $remaining = $requestedQty;
        $allocations = [];

        $batches = ProductBatch::query()
            ->where('product_id', $productId)
            ->whereIn('status', config('pharmacy.sellable_batch_statuses', ['active']))
            ->where('expired_date', '>=', now()->toDateString())
            ->orderBy('expired_date')
            ->orderBy('id')
            ->get();

        foreach ($batches as $batch) {
            if ($remaining <= 0) {
                break;
            }
            if (!$this->batchGuard->isSellable($batch)) {
                continue;
            }

            $row = Product_Warehouse::query()
                ->where('product_id', $productId)
                ->where('warehouse_id', $warehouseId)
                ->where('product_batch_id', $batch->id)
                ->first();

            if (!$row || $row->qty <= 0) {
                continue;
            }

            $take = min((float) $row->qty, $remaining);
            $allocations[] = [
                'product_batch_id' => $batch->id,
                'qty' => $take,
                'batch_no' => $batch->batch_no,
                'expired_date' => $batch->expired_date,
            ];
            $remaining -= $take;
        }

        if ($remaining > 0.0001) {
            return [];
        }

        return $allocations;
    }

    public function eligibleBatches(int $productId, int $warehouseId): Collection
    {
        return ProductBatch::query()
            ->where('product_id', $productId)
            ->whereIn('status', config('pharmacy.sellable_batch_statuses', ['active']))
            ->where('expired_date', '>=', now()->toDateString())
            ->orderBy('expired_date')
            ->get()
            ->filter(function (ProductBatch $batch) use ($productId, $warehouseId) {
                if (!$this->batchGuard->isSellable($batch)) {
                    return false;
                }

                return Product_Warehouse::query()
                    ->where('product_id', $productId)
                    ->where('warehouse_id', $warehouseId)
                    ->where('product_batch_id', $batch->id)
                    ->where('qty', '>', 0)
                    ->exists();
            });
    }
}