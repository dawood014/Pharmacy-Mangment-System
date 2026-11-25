<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\PrescriptionItem;
use App\Models\Product;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Str;

class PrescriptionController extends Controller
{
    public function index()
    {
        $role = Role::find(Auth::user()->role_id);
        if (!$role->hasPermissionTo('prescriptions-index')) {
            return redirect()->back()->with('not_permitted', __('db.Sorry! You are not allowed to access this module'));
        }

        $prescriptions = Prescription::with(['patient', 'doctor'])->orderByDesc('id')->paginate(20);
        return view('backend.pharmacy.prescriptions.index', compact('prescriptions'));
    }

    public function create()
    {
        $role = Role::find(Auth::user()->role_id);
        if (!$role->hasPermissionTo('prescriptions-add')) {
            return redirect()->back()->with('not_permitted', __('db.Sorry! You are not allowed to access this module'));
        }

        $patients = Patient::where('is_active', true)->orderBy('name')->get();
        $doctors = Doctor::where('is_active', true)->orderBy('name')->get();
        $medicines = Product::where('is_active', true)->where('is_medicine', true)->orderBy('name')->get();

        return view('backend.pharmacy.prescriptions.create', compact('patients', 'doctors', 'medicines'));
    }

    public function store(Request $request)
    {
        $role = Role::find(Auth::user()->role_id);
        if (!$role->hasPermissionTo('prescriptions-add')) {
            return redirect()->back()->with('not_permitted', __('db.Sorry! You are not allowed to access this module'));
        }

        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'nullable|exists:doctors,id',
            'prescription_date' => 'required|date',
            'notes' => 'nullable',
            'file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'product_id' => 'nullable|array',
            'product_id.*' => 'integer|exists:products,id',
            'dosage_instructions' => 'nullable|array',
            'prescribed_qty' => 'nullable|array',
        ]);

        $path = null;
        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('prescriptions', 'public');
        }

        $prescription = Prescription::create([
            'prescription_number' => 'RX-'.date('Ymd').'-'.strtoupper(Str::random(6)),
            'patient_id' => $validated['patient_id'],
            'doctor_id' => $validated['doctor_id'] ?? null,
            'prescription_date' => $validated['prescription_date'],
            'file_path' => $path,
            'verification_status' => 'pending',
            'notes' => $validated['notes'] ?? null,
            'created_by' => Auth::id(),
        ]);

        $productIds = $request->input('product_id', []);
        foreach ($productIds as $i => $productId) {
            if (!$productId) {
                continue;
            }
            PrescriptionItem::create([
                'prescription_id' => $prescription->id,
                'product_id' => $productId,
                'dosage_instructions' => $request->input('dosage_instructions.'.$i),
                'prescribed_qty' => $request->input('prescribed_qty.'.$i),
            ]);
        }

        return redirect()->route('prescriptions.index')->with('message', 'Prescription recorded.');
    }

    public function show(Prescription $prescription)
    {
        $role = Role::find(Auth::user()->role_id);
        if (!$role->hasPermissionTo('prescriptions-index')) {
            return redirect()->back()->with('not_permitted', __('db.Sorry! You are not allowed to access this module'));
        }

        $prescription->load(['patient', 'doctor', 'items.product']);
        return view('backend.pharmacy.prescriptions.show', compact('prescription'));
    }

    public function verify(Prescription $prescription)
    {
        $role = Role::find(Auth::user()->role_id);
        if (!$role->hasPermissionTo('prescriptions-verify')) {
            return redirect()->back()->with('not_permitted', __('db.Sorry! You are not allowed to access this module'));
        }

        $prescription->update([
            'verification_status' => 'verified',
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        return redirect()->back()->with('message', 'Prescription verified.');
    }

    public function reject(Prescription $prescription)
    {
        $role = Role::find(Auth::user()->role_id);
        if (!$role->hasPermissionTo('prescriptions-verify')) {
            return redirect()->back()->with('not_permitted', __('db.Sorry! You are not allowed to access this module'));
        }

        $prescription->update([
            'verification_status' => 'rejected',
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        return redirect()->back()->with('message', 'Prescription rejected.');
    }
}