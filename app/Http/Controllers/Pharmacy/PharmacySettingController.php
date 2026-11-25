<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use App\Models\PharmacySetting;
use Auth;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class PharmacySettingController extends Controller
{
    public function edit()
    {
        $role = Role::find(Auth::user()->role_id);
        if (!$role->hasPermissionTo('pharmacy-settings')) {
            return redirect()->back()->with('not_permitted', __('db.Sorry! You are not allowed to access this module'));
        }

        $settings = PharmacySetting::first() ?? new PharmacySetting();
        return view('backend.pharmacy.settings.edit', compact('settings'));
    }

    public function update(Request $request)
    {
        $role = Role::find(Auth::user()->role_id);
        if (!$role->hasPermissionTo('pharmacy-settings')) {
            return redirect()->back()->with('not_permitted', __('db.Sorry! You are not allowed to access this module'));
        }

        $data = $request->validate([
            'pharmacy_name' => 'nullable|max:255',
            'pharmacy_license' => 'nullable|max:255',
            'pharmacist_registration' => 'nullable|max:255',
            'timezone' => 'nullable|max:64',
            'expiry_alert_days_1' => 'nullable|integer|min:1|max:365',
            'expiry_alert_days_2' => 'nullable|integer|min:1|max:365',
            'expiry_alert_days_3' => 'nullable|integer|min:1|max:365',
            'enforce_fefo' => 'boolean',
            'block_expired_sales' => 'boolean',
            'legacy_stock_requires_expiry' => 'boolean',
            'regulatory_notes' => 'nullable',
        ]);

        $data['enforce_fefo'] = $request->boolean('enforce_fefo');
        $data['block_expired_sales'] = $request->boolean('block_expired_sales');
        $data['legacy_stock_requires_expiry'] = $request->boolean('legacy_stock_requires_expiry');

        $settings = PharmacySetting::first();
        if ($settings) {
            $settings->update($data);
        } else {
            PharmacySetting::create($data);
        }

        return redirect()->back()->with('message', 'Pharmacy settings saved.');
    }
}