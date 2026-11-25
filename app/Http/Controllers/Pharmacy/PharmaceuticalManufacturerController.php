<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use App\Models\PharmaceuticalManufacturer;
use Auth;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class PharmaceuticalManufacturerController extends Controller
{
    public function index()
    {
        $role = Role::find(Auth::user()->role_id);
        if (!$role->hasPermissionTo('pharma-manufacturers-index')) {
            return redirect()->back()->with('not_permitted', __('db.Sorry! You are not allowed to access this module'));
        }

        $manufacturers = PharmaceuticalManufacturer::orderBy('name')->paginate(20);
        return view('backend.pharmacy.manufacturers.index', compact('manufacturers'));
    }

    public function create()
    {
        $role = Role::find(Auth::user()->role_id);
        if (!$role->hasPermissionTo('pharma-manufacturers-add')) {
            return redirect()->back()->with('not_permitted', __('db.Sorry! You are not allowed to access this module'));
        }

        return view('backend.pharmacy.manufacturers.create');
    }

    public function store(Request $request)
    {
        $role = Role::find(Auth::user()->role_id);
        if (!$role->hasPermissionTo('pharma-manufacturers-add')) {
            return redirect()->back()->with('not_permitted', __('db.Sorry! You are not allowed to access this module'));
        }

        $data = $request->validate([
            'name' => 'required|max:255',
            'country' => 'nullable|max:100',
            'license_number' => 'nullable|max:100',
            'phone' => 'nullable|max:50',
            'email' => 'nullable|email|max:255',
        ]);
        $data['is_active'] = true;
        PharmaceuticalManufacturer::create($data);

        return redirect()->route('pharma-manufacturers.index')->with('message', 'Manufacturer saved.');
    }

    public function edit(PharmaceuticalManufacturer $pharma_manufacturer)
    {
        $role = Role::find(Auth::user()->role_id);
        if (!$role->hasPermissionTo('pharma-manufacturers-edit')) {
            return redirect()->back()->with('not_permitted', __('db.Sorry! You are not allowed to access this module'));
        }

        return view('backend.pharmacy.manufacturers.edit', ['manufacturer' => $pharma_manufacturer]);
    }

    public function update(Request $request, PharmaceuticalManufacturer $pharma_manufacturer)
    {
        $role = Role::find(Auth::user()->role_id);
        if (!$role->hasPermissionTo('pharma-manufacturers-edit')) {
            return redirect()->back()->with('not_permitted', __('db.Sorry! You are not allowed to access this module'));
        }

        $data = $request->validate([
            'name' => 'required|max:255',
            'country' => 'nullable|max:100',
            'license_number' => 'nullable|max:100',
            'phone' => 'nullable|max:50',
            'email' => 'nullable|email|max:255',
            'is_active' => 'boolean',
        ]);
        $pharma_manufacturer->update($data);

        return redirect()->route('pharma-manufacturers.index')->with('message', 'Manufacturer updated.');
    }
}