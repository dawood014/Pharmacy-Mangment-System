<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $fillable = [
        'name', 'phone', 'email', 'cnic', 'address', 'date_of_birth',
        'gender', 'allergies', 'notes', 'is_active',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'is_active' => 'boolean',
    ];

    public function prescriptions()
    {
        return $this->hasMany(Prescription::class);
    }
}