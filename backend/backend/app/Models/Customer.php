<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Loan;
use App\Models\Vehicle;

class Customer extends Model
{
    protected $fillable = [
        'customer_code',
        'customer_name',
        'father_name',
        'mobile',
        'alternate_mobile',
        'aadhaar',
        'pan',
        'address',
        'city',
        'state',
        'pincode',
        'occupation',
        'monthly_income',
        'photo',
        'aadhaar_file',
        'pan_file',
        'dl_file',
        'reference_name',
        'reference_mobile',
        'active'
    ];

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    public function vehicles()
    {
        return $this->hasMany(Vehicle::class);
    }
    public function guarantors()
{
    return $this->hasMany(Guarantor::class);
}
}