<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use App\Models\ProductBatch;
use App\Services\Pharmacy\BatchGuard;
use Auth;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class ExpiryManagementController extends Controller
{
    public function __construct(
        protected BatchGuard $batchGuard
    ) {
    }

    public function index(Request $request)
    {
        $role = Role::find(Auth::user()->role_id);
        if (!$role->hasPermissionTo('expiry-management-index')) {
            return redirect()->back()->with('not_permitted', __('db.Sorry! You are not allowed to access this module'));
        }

        $filter = $request->get('filter', 'near_30');
        $today = Carbon::today();

        $query = ProductBatch::query()
            ->join('products', 'products.id', '=', 'product_batches.product_id')
            ->where('product_batches.qty', '>', 0)
            ->select(
                'product_batches.*',
                'products.name as product_name',
                'products.code as product_code',
                'products.cost as product_cost'
            );

        switch ($filter) {
            case 'expired':
                $query->whereDate('product_batches.expired_date', '<', $today);
                break;
            case 'near_60':
                $query->whereDate('product_batches.expired_date', '>=', $today)
                    ->whereDate('product_batches.expired_date', '<=', $today->copy()->addDays(60));
                break;
            case 'near_90':
                $query->whereDate('product_batches.expired_date', '>=', $today)
                    ->whereDate('product_batches.expired_date', '<=', $today->copy()->addDays(90));
                break;
            case 'custom':
                if ($request->filled('from') && $request->filled('to')) {
                    $query->whereBetween('product_batches.expired_date', [$request->from, $request->to]);
                }
                break;
            case 'near_30':
            default:
                $query->whereDate('product_batches.expired_date', '>=', $today)
                    ->whereDate('product_batches.expired_date', '<=', $today->copy()->addDays(30));
                break;
        }

        $batches = $query->orderBy('product_batches.expired_date')->paginate(30)->withQueryString();

        foreach ($batches as $batch) {
            $batch->expiry_tier = $this->batchGuard->expiryTier($batch->expired_date);
        }

        return view('backend.pharmacy.expiry.index', compact('batches', 'filter'));
    }
}