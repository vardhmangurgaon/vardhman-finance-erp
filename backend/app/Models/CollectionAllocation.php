<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CollectionAllocation extends Model
{
    /**
     * Mass Assignable Fields
     */
    protected $fillable = [

        'collection_id',
        'emi_schedule_id',
        'allocated_amount',
        'remarks',

    ];

    /**
     * Attribute Casting
     */
    protected $casts = [

        'allocated_amount' => 'decimal:2',

    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Parent Collection
     */
    public function collection(): BelongsTo
    {
        return $this->belongsTo(Collection::class);
    }

    /**
     * EMI Schedule
     */
    public function emiSchedule(): BelongsTo
    {
        return $this->belongsTo(EmiSchedule::class);
    }

    /**
     * Loan (Through EMI)
     */
    public function loan()
    {
        return $this->emiSchedule?->loan;
    }

    /**
     * Customer (Through Loan)
     */
    public function customer()
    {
        return $this->loan()?->customer;
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors
    |--------------------------------------------------------------------------
    */

    /**
     * Formatted Allocation
     */
    public function getFormattedAmountAttribute(): string
    {
        return number_format($this->allocated_amount, 2);
    }
}
public function allocations()
{
    return $this->hasMany(CollectionAllocation::class);
}