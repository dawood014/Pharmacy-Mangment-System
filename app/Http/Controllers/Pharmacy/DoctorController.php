<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use Auth;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class DoctorController extends Controller
{
    public function index()
    {
        $role = Role::find(Auth::user()->role_id);
        if (!$role->hasPermissionTo('doctors-index')) {
            return redirect()->back()->with('not_permitted', __('db.Sorry! You are not allowed to access this module'));
        }

        $doctors = Doctor::where('is_active', true)->orderBy('name')->paginate(25);
        return view('backend.pharmacy.doctors.index', compact('doctors'));
    }

    public function create()
    {
        $role = Role::find(Auth::user()->role_id);
        if (!$role->hasPermissionTo('doctors-add')) {
            return redirect()->back()->with('not_permitted', __('db.Sorry! You are not allowed to access this module'));
        }

        return view('backend.pharmacy.doctors.create');
    }

    public function store(Request $request)
    {
        $role = Role::find(Auth::user()->role_id);
        if (!$role->hasPermissionTo('doctors-add')) {
            return redirect()->back()->with('not_permitted', __('db.Sorry! You are not allowed to access this module'));
        }

        $data = $request->validate([
            'name' => 'required|max:255',
            'specialization' => 'nullable|max:150',
            'registration_number' => 'nullable|max:100',
            'phone' => 'nullable|max:50',
            'hospital' => 'nullable|max:255',
        ]);
        $data['is_active'] = true;
        Doctor::create($data);

        return redirect()->route('doctors.index')->with('message', 'Doctor saved.');
    }

    public function edit(Doctor $doctor)
    {
        $role = Role::find(Auth::user()->role_id);
        if (!$role->hasPermissionTo('doctors-edit')) {
            return redirect()->back()->with('not_permitted', __('db.Sorry! You are not allowed to access this module'));
        }

        return view('backend.pharmacy.doctors.edit', compact('doctor'));
    }

    public function update(Request $request, Doctor $doctor)
    {
        $role = Role::find(Auth::user()->role_id);
        if (!$role->hasPermissionTo('doctors-edit')) {
            return redirect()->back()->with('not_permitted', __('db.Sorry! You are not allowed to access this module'));
        }

        $data = $request->validate([
            'name' => 'required|max:255',
            'specialization' => 'nullable|max:150',
            'registration_number' => 'nullable|max:100',
            'phone' => 'nullable|max:50',
            'hospital' => 'nullable|max:255',
        ]);
        $doctor->update($data);

        return redirect()->route('doctors.index')->with('message', 'Doctor updated.');
    }
}