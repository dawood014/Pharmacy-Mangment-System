<?php

namespace App\Services\Pharmacy;

use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\Product_Warehouse;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardMetrics
{
    public function __construct(
        protected BatchGuard $batchGuard
    ) {
    }

    public function snapshot(?int $warehouseId = null): array
    {
        $today = Carbon::today()->toDateString();

        $medicineQuery = Product::query()->where('is_active', true);
        $totalMedicines = (clone $medicineQuery)->where('is_medicine', true)->count();
        $totalProducts = (clone $medicineQuery)->count();

        $stockQuery = Product_Warehouse::query()
            ->join('products', 'products.id', '=', 'product_warehouse.product_id')
            ->where('products.is_active', true);

        if ($warehouseId) {
            $stockQuery->where('product_warehouse.warehouse_id', $warehouseId);
        }

        $totalStockQty = (clone $stockQuery)->sum('product_warehouse.qty');
        $stockValue = (clone $stockQuery)
            ->select(DB::raw('SUM(product_warehouse.qty * products.cost) as val'))
            ->value('val') ?? 0;

        $lowStock = Product::query()
            ->where('is_active', true)
            ->whereColumn('qty', '<', 'alert_quantity')
            ->where('alert_quantity', '>', 0)
            ->count();

        $outOfStock = Product::query()
            ->where('is_active', true)
            ->where('qty', '<=', 0)
            ->count();

        $expiredBatches = ProductBatch::query()
            ->where('qty', '>', 0)
            ->whereDate('expired_date', '<', $today)
            ->count();

        $nearExpiry30 = ProductBatch::query()
            ->where('qty', '>', 0)
            ->whereDate('expired_date', '>=', $today)
            ->whereDate('expired_date', '<=', Carbon::today()->addDays(30)->toDateString())
            ->count();

        $expiredValue = ProductBatch::query()
            ->join('products', 'products.id', '=', 'product_batches.product_id')
            ->where('product_batches.qty', '>', 0)
            ->whereDate('product_batches.expired_date', '<', $today)
            ->sum(DB::raw('product_batches.qty * products.cost'));

        return [
            'total_medicines' => $totalMedicines,
            'total_products' => $totalProducts,
            'total_stock_qty' => $totalStockQty,
            'stock_value' => $stockValue,
            'low_stock' => $lowStock,
            'out_of_stock' => $outOfStock,
            'expired_batches' => $expiredBatches,
            'near_expiry_30' => $nearExpiry30,
            'expired_stock_value' => $expiredValue,
        ];
    }
}