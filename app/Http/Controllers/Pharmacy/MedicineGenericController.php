<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use App\Models\MedicineGeneric;
use Auth;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class MedicineGenericController extends Controller
{
    public function index()
    {
        $role = Role::find(Auth::user()->role_id);
        if (!$role->hasPermissionTo('medicine-generics-index')) {
            return redirect()->back()->with('not_permitted', __('db.Sorry! You are not allowed to access this module'));
        }

        $generics = MedicineGeneric::orderBy('name')->paginate(20);
        return view('backend.pharmacy.generics.index', compact('generics'));
    }

    public function create()
    {
        $role = Role::find(Auth::user()->role_id);
        if (!$role->hasPermissionTo('medicine-generics-add')) {
            return redirect()->back()->with('not_permitted', __('db.Sorry! You are not allowed to access this module'));
        }

        return view('backend.pharmacy.generics.create');
    }

    public function store(Request $request)
    {
        $role = Role::find(Auth::user()->role_id);
        if (!$role->hasPermissionTo('medicine-generics-add')) {
            return redirect()->back()->with('not_permitted', __('db.Sorry! You are not allowed to access this module'));
        }

        $data = $request->validate([
            'name' => 'required|max:255',
            'salt_name' => 'nullable|max:255',
            'description' => 'nullable',
        ]);
        $data['is_active'] = true;
        MedicineGeneric::create($data);

        return redirect()->route('medicine-generics.index')->with('message', 'Generic name saved.');
    }

    public function edit(MedicineGeneric $medicine_generic)
    {
        $role = Role::find(Auth::user()->role_id);
        if (!$role->hasPermissionTo('medicine-generics-edit')) {
            return redirect()->back()->with('not_permitted', __('db.Sorry! You are not allowed to access this module'));
        }

        return view('backend.pharmacy.generics.edit', ['generic' => $medicine_generic]);
    }

    public function update(Request $request, MedicineGeneric $medicine_generic)
    {
        $role = Role::find(Auth::user()->role_id);
        if (!$role->hasPermissionTo('medicine-generics-edit')) {
            return redirect()->back()->with('not_permitted', __('db.Sorry! You are not allowed to access this module'));
        }

        $data = $request->validate([
            'name' => 'required|max:255',
            'salt_name' => 'nullable|max:255',
            'description' => 'nullable',
            'is_active' => 'boolean',
        ]);
        $medicine_generic->update($data);

        return redirect()->route('medicine-generics.index')->with('message', 'Generic name updated.');
    }

    public function destroy(MedicineGeneric $medicine_generic)
    {
        $role = Role::find(Auth::user()->role_id);
        if (!$role->hasPermissionTo('medicine-generics-delete')) {
            return redirect()->back()->with('not_permitted', __('db.Sorry! You are not allowed to access this module'));
        }

        $medicine_generic->update(['is_active' => false]);
        return redirect()->route('medicine-generics.index')->with('message', 'Generic deactivated.');
    }
}