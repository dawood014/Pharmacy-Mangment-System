<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\Product_Warehouse;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class LegacyStockController extends Controller
{
    public function index()
    {
        $role = Role::find(Auth::user()->role_id);
        if (!$role->hasPermissionTo('legacy-stock-reconcile')) {
            return redirect()->back()->with('not_permitted', __('db.Sorry! You are not allowed to access this module'));
        }

        $products = Product::query()
            ->where('is_active', true)
            ->where('is_batch', true)
            ->where('qty', '>', 0)
            ->whereDoesntHave('batches')
            ->orderBy('name')
            ->paginate(25);

        return view('backend.pharmacy.legacy_stock.index', compact('products'));
    }

    public function assign(Request $request)
    {
        $role = Role::find(Auth::user()->role_id);
        if (!$role->hasPermissionTo('legacy-stock-reconcile')) {
            return redirect()->back()->with('not_permitted', __('db.Sorry! You are not allowed to access this module'));
        }

        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'warehouse_id' => 'required|integer',
            'batch_no' => 'required|max:100',
            'expired_date' => 'required|date|after:today',
            'manufactured_date' => 'nullable|date',
            'quantity' => 'required|numeric|min:0.0001',
        ]);

        DB::transaction(function () use ($data) {
            $batch = ProductBatch::create([
                'product_id' => $data['product_id'],
                'batch_no' => $data['batch_no'],
                'expired_date' => $data['expired_date'],
                'manufactured_date' => $data['manufactured_date'] ?? null,
                'qty' => $data['quantity'],
                'status' => 'active',
                'warehouse_id' => $data['warehouse_id'],
            ]);

            Product_Warehouse::updateOrCreate(
                [
                    'product_id' => $data['product_id'],
                    'warehouse_id' => $data['warehouse_id'],
                    'product_batch_id' => $batch->id,
                ],
                ['qty' => $data['quantity']]
            );
        });

        return redirect()->back()->with('message', 'Legacy stock assigned to verified batch.');
    }
}