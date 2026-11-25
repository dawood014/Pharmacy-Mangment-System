<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prescription extends Model
{
    protected $fillable = [
        'prescription_number', 'patient_id', 'doctor_id', 'prescription_date',
        'file_path', 'verification_status', 'verified_by', 'verified_at',
        'sale_id', 'notes', 'created_by',
    ];

    protected $casts = [
        'prescription_date' => 'date',
        'verified_at' => 'datetime',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function items()
    {
        return $this->hasMany(PrescriptionItem::class);
    }

    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }
}