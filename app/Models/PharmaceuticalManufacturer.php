<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PharmaceuticalManufacturer extends Model
{
    protected $fillable = [
        'name', 'country', 'license_number', 'phone', 'email', 'is_active',
    ];
}