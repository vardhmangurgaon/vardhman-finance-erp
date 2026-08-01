<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Collection extends Model
{
    protected $fillable = [
        'receipt_no',
        'loan_id',
        'emi_schedule_id',
        'collection_date',
        'amount',
        'payment_mode',
        'transaction_no',
        'remarks',
    ];

    /**
     * Loan
     */
    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    /**
     * EMI Schedule
     */
    public function emi()
    {
        return $this->belongsTo(EmiSchedule::class, 'emi_schedule_id');
    }

    /**
     * Customer (through Loan)
     */
    public function customer()
    {
        return $this->hasOneThrough(
            Customer::class,
            Loan::class,
            'id',          // Foreign key on loans table
            'id',          // Foreign key on customers table
            'loan_id',     // Local key on collections table
            'customer_id'  // Local key on loans table
        );
    }
}