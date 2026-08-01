<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $fillable = [

        'vehicle_code',
        'customer_id',
        'loan_id',

        'company',
        'model',
        'variant',
        'color',

        'chassis_no',
        'engine_no',
        'battery_no',

        'registration_no',
        'registration_date',

        'insurance_company',
        'policy_no',
        'insurance_expiry',

        'vehicle_photo',
        'rc_copy',
        'insurance_copy',

        'status'

    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }
}