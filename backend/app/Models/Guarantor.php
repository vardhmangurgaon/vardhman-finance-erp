<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guarantor extends Model
{
    protected $fillable = [

        'guarantor_code',

        'customer_id',

        'loan_id',

        'guarantor_name',

        'father_name',

        'mobile',

        'alternate_mobile',

        'aadhaar',

        'pan',

        'occupation',

        'monthly_income',

        'address',

        'city',

        'state',

        'pincode',

        'relation',

        'photo',

        'aadhaar_file',

        'pan_file',

        'address_proof',

        'remarks',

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