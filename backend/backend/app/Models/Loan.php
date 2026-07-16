<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $fillable = [
        'loan_no',
        'customer_id',
        'loan_date',
        'vehicle_price',
        'down_payment',
        'finance_amount',
        'interest_rate',
        'tenure',
        'emi',
        'first_emi_date',
        'collection_type',
        'processing_fee',
        'insurance',
        'other_charge',
        'remarks',
        'status'
    ];

    /**
     * Customer who owns this loan
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Vehicle attached to this loan
     */
    public function vehicle()
    {
        return $this->hasOne(Vehicle::class);
    }

    /**
     * Loan Guarantors
     */
    public function guarantors()
    {
        return $this->hasMany(Guarantor::class);
    }

    /**
     * EMI Schedule
     */
    public function emiSchedules()
    {
        return $this->hasMany(EmiSchedule::class);
    }

    /**
     * Collections received against this loan
     */
    public function collections()
    {
        return $this->hasMany(Collection::class);
    }
}