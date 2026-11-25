<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PharmacySetting extends Model
{
    protected $fillable = [
        'pharmacy_name', 'pharmacy_license', 'pharmacist_registration', 'timezone',
        'expiry_alert_days_1', 'expiry_alert_days_2', 'expiry_alert_days_3',
        'enforce_fefo', 'block_expired_sales', 'legacy_stock_requires_expiry', 'regulatory_notes',
    ];

    protected $casts = [
        'enforce_fefo' => 'boolean',
        'block_expired_sales' => 'boolean',
        'legacy_stock_requires_expiry' => 'boolean',
    ];
}