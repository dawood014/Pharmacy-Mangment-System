<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use App\Services\Pharmacy\FefoBatchSelector;
use Illuminate\Http\Request;

class PharmacyPosController extends Controller
{
    public function __construct(
        protected FefoBatchSelector $fefo
    ) {
    }

    public function fefoBatch(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
            'warehouse_id' => 'required|integer',
            'qty' => 'nullable|numeric',
        ]);

        $productId = (int) $request->product_id;
        $warehouseId = (int) $request->warehouse_id;

        if ($request->filled('qty')) {
            $allocations = $this->fefo->allocateQuantity($productId, $warehouseId, (float) $request->qty);
            if (empty($allocations)) {
                return response()->json(['message' => 'Insufficient eligible batch stock.'], 422);
            }
            return response()->json(['allocations' => $allocations]);
        }

        $default = $this->fefo->defaultWarehouseRow($productId, $warehouseId);
        if (!$default) {
            return response()->json(['message' => 'No sellable batch found.'], 404);
        }

        $batch = $default['batch'];
        $row = $default['product_warehouse'];

        return response()->json([
            'product_batch_id' => $batch->id,
            'batch_no' => $batch->batch_no,
            'expired_date' => $batch->expired_date,
            'qty' => $row->qty,
        ]);
    }
}