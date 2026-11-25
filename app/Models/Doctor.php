<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    protected $fillable = [
        'name', 'specialization', 'registration_number', 'phone', 'hospital', 'is_active',
    ];

    public function prescriptions()
    {
        return $this->hasMany(Prescription::class);
    }
}