<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmiSchedule extends Model
{
    /**
     * Mass Assignable Fields
     */
    protected $fillable = [

        'loan_id',
        'emi_no',
        'due_date',
        'emi_amount',
        'paid_amount',
        'balance_amount',
        'paid_date',
        'status',

    ];

    /**
     * Attribute Casting
     */
    protected $casts = [

        'due_date'       => 'date',

        'paid_date'      => 'date',

        'emi_amount'     => 'decimal:2',

        'paid_amount'    => 'decimal:2',

        'balance_amount' => 'decimal:2',

    ];

    /**
     * Loan
     */
    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    /**
     * Collections for this EMI
     */
    public function collections()
    {
        return $this->hasMany(Collection::class);
    }

    /**
     * Check if EMI is Paid
     */
    public function isPaid()
    {
        return $this->status === 'Paid';
    }

    /**
     * Check if EMI is Pending
     */
    public function isPending()
    {
        return $this->status === 'Pending';
    }

    /**
     * Check if EMI is Overdue
     */
    public function isOverdue()
    {
        return $this->status === 'Overdue';
    }
}