<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    /**
     * Mass Assignable Fields
     */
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
        'active',

    ];

    /**
     * Attribute Casting
     */
    protected $casts = [

        'monthly_income' => 'decimal:2',

        'active' => 'boolean',

    ];

    /**
     * Customer Loans
     */
    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    /**
     * Customer Vehicles
     */
    public function vehicles()
    {
        return $this->hasMany(Vehicle::class);
    }

    /**
     * Customer Guarantors
     */
    public function guarantors()
    {
        return $this->hasMany(Guarantor::class);
    }

    /**
     * Active Loans
     */
    public function activeLoans()
    {
        return $this->hasMany(Loan::class)
                    ->where('status', 'Active');
    }

    /**
     * Closed Loans
     */
    public function closedLoans()
    {
        return $this->hasMany(Loan::class)
                    ->where('status', 'Closed');
    }
}