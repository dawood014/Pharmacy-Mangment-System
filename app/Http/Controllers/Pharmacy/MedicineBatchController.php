<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use App\Models\MedicineRecall;
use App\Models\ProductBatch;
use Auth;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class MedicineBatchController extends Controller
{
    public function index(Request $request)
    {
        $role = Role::find(Auth::user()->role_id);
        if (!$role->hasPermissionTo('medicine-batches-index')) {
            return redirect()->back()->with('not_permitted', __('db.Sorry! You are not allowed to access this module'));
        }

        $query = ProductBatch::with('product')->where('qty', '>', 0);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($b) use ($q) {
                $b->where('batch_no', 'like', "%{$q}%")
                    ->orWhereHas('product', fn ($p) => $p->where('name', 'like', "%{$q}%")->orWhere('code', 'like', "%{$q}%"));
            });
        }

        $batches = $query->orderBy('expired_date')->paginate(25)->withQueryString();
        return view('backend.pharmacy.batches.index', compact('batches'));
    }

    public function quarantine(ProductBatch $batch)
    {
        $role = Role::find(Auth::user()->role_id);
        if (!$role->hasPermissionTo('medicine-batches-edit')) {
            return redirect()->back()->with('not_permitted', __('db.Sorry! You are not allowed to access this module'));
        }

        $batch->update(['status' => 'quarantine', 'quarantined_at' => now()]);
        return redirect()->back()->with('message', 'Batch quarantined.');
    }

    public function recall(Request $request, ProductBatch $batch)
    {
        $role = Role::find(Auth::user()->role_id);
        if (!$role->hasPermissionTo('medicine-batches-edit')) {
            return redirect()->back()->with('not_permitted', __('db.Sorry! You are not allowed to access this module'));
        }

        $request->validate(['reason' => 'required|max:500']);

        $batch->update(['status' => 'recalled', 'recalled_at' => now()]);

        MedicineRecall::create([
            'product_batch_id' => $batch->id,
            'reason' => $request->reason,
            'initiated_by' => Auth::id(),
            'recalled_at' => now(),
            'notes' => $request->notes,
        ]);

        return redirect()->back()->with('message', 'Batch recalled.');
    }

    public function release(ProductBatch $batch)
    {
        $role = Role::find(Auth::user()->role_id);
        if (!$role->hasPermissionTo('medicine-batches-edit')) {
            return redirect()->back()->with('not_permitted', __('db.Sorry! You are not allowed to access this module'));
        }

        $batch->update(['status' => 'active', 'quarantined_at' => null, 'recalled_at' => null]);
        return redirect()->back()->with('message', 'Batch released to active stock.');
    }
}