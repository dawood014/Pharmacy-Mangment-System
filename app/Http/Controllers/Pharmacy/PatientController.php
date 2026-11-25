<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Auth;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class PatientController extends Controller
{
    public function index()
    {
        $role = Role::find(Auth::user()->role_id);
        if (!$role->hasPermissionTo('patients-index')) {
            return redirect()->back()->with('not_permitted', __('db.Sorry! You are not allowed to access this module'));
        }

        $patients = Patient::where('is_active', true)->orderBy('name')->paginate(25);
        return view('backend.pharmacy.patients.index', compact('patients'));
    }

    public function create()
    {
        $role = Role::find(Auth::user()->role_id);
        if (!$role->hasPermissionTo('patients-add')) {
            return redirect()->back()->with('not_permitted', __('db.Sorry! You are not allowed to access this module'));
        }

        return view('backend.pharmacy.patients.create');
    }

    public function store(Request $request)
    {
        $role = Role::find(Auth::user()->role_id);
        if (!$role->hasPermissionTo('patients-add')) {
            return redirect()->back()->with('not_permitted', __('db.Sorry! You are not allowed to access this module'));
        }

        $data = $request->validate([
            'name' => 'required|max:255',
            'phone' => 'nullable|max:50',
            'email' => 'nullable|email',
            'cnic' => 'nullable|max:20',
            'address' => 'nullable',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|max:20',
            'allergies' => 'nullable',
            'notes' => 'nullable',
        ]);
        $data['is_active'] = true;
        Patient::create($data);

        return redirect()->route('patients.index')->with('message', 'Patient registered.');
    }

    public function edit(Patient $patient)
    {
        $role = Role::find(Auth::user()->role_id);
        if (!$role->hasPermissionTo('patients-edit')) {
            return redirect()->back()->with('not_permitted', __('db.Sorry! You are not allowed to access this module'));
        }

        return view('backend.pharmacy.patients.edit', compact('patient'));
    }

    public function update(Request $request, Patient $patient)
    {
        $role = Role::find(Auth::user()->role_id);
        if (!$role->hasPermissionTo('patients-edit')) {
            return redirect()->back()->with('not_permitted', __('db.Sorry! You are not allowed to access this module'));
        }

        $data = $request->validate([
            'name' => 'required|max:255',
            'phone' => 'nullable|max:50',
            'email' => 'nullable|email',
            'cnic' => 'nullable|max:20',
            'address' => 'nullable',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|max:20',
            'allergies' => 'nullable',
            'notes' => 'nullable',
        ]);
        $patient->update($data);

        return redirect()->route('patients.index')->with('message', 'Patient updated.');
    }
}