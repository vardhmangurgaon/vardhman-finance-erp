<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    /**
     * Mass Assignable Fields
     */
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
        'status',
    ];

    /**
     * Attribute Casting
     */
    protected $casts = [
        'loan_date'        => 'date',
        'first_emi_date'   => 'date',
        'vehicle_price'    => 'decimal:2',
        'down_payment'     => 'decimal:2',
        'finance_amount'   => 'decimal:2',
        'interest_rate'    => 'decimal:2',
        'emi'              => 'decimal:2',
        'processing_fee'   => 'decimal:2',
        'insurance'        => 'decimal:2',
        'other_charge'     => 'decimal:2',
    ];

    /**
     * Customer
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Vehicle
     */
    public function vehicle()
    {
        return $this->hasOne(Vehicle::class);
    }

    /**
     * Guarantors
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
     * Collections
     */
    public function collections()
    {
        return $this->hasMany(Collection::class);
    }

    /**
     * Pending EMIs
     */
    public function pendingEmis()
    {
        return $this->hasMany(EmiSchedule::class)
            ->where('status', 'Pending');
    }

    /**
     * Paid EMIs
     */
    public function paidEmis()
    {
        return $this->hasMany(EmiSchedule::class)
            ->where('status', 'Paid');
    }

    /**
     * Overdue EMIs
     */
    public function overdueEmis()
    {
        return $this->hasMany(EmiSchedule::class)
            ->where('status', 'Overdue');
    }

    /**
     * Next Pending EMI
     */
    public function nextPendingEmi()
    {
        return $this->hasOne(EmiSchedule::class)
            ->where('status', '!=', 'Paid')
            ->orderBy('emi_no');
    }

    /**
     * Outstanding Amount
     */
    public function outstandingAmount()
    {
        return $this->emiSchedules()->sum('balance_amount');
    }
}