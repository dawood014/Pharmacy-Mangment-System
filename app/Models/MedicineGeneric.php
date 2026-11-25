<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicineGeneric extends Model
{
    protected $fillable = ['name', 'salt_name', 'description', 'is_active'];
}