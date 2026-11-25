<?php

return [

    'timezone_default' => 'Asia/Karachi',

    'currency_code' => 'PKR',

    'dosage_forms' => [
        'tablets',
        'capsules',
        'syrups',
        'injections',
        'creams',
        'ointments',
        'drops',
        'inhalers',
        'sachets',
        'medical_devices',
        'surgical_products',
        'healthcare_products',
    ],

    'batch_statuses' => [
        'active' => 'Active',
        'quarantine' => 'Quarantined',
        'recalled' => 'Recalled',
        'expired' => 'Expired',
        'disposed' => 'Disposed',
    ],

    'sellable_batch_statuses' => ['active'],

    'expiry_colors' => [
        'expired' => '#DC2626',
        'within_30' => '#F59E0B',
        'within_60' => '#EAB308',
        'valid' => '#16A34A',
    ],

    'payment_methods_pakistan' => [
        'cash',
        'bank_transfer',
        'jazzcash',
        'easypaisa',
    ],
];