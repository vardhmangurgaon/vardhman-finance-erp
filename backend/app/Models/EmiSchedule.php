<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Loan
     */
    public function loan(): BelongsTo
    {
        return $this->belongsTo(Loan::class);
    }

    /**
     * Collection Allocations
     */
    public function allocations(): HasMany
    {
        return $this->hasMany(CollectionAllocation::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Helper Methods
    |--------------------------------------------------------------------------
    */

    /**
     * Is EMI Paid
     */
    public function isPaid(): bool
    {
        return $this->status === 'Paid';
    }

    /**
     * Is EMI Partial
     */
    public function isPartial(): bool
    {
        return $this->status === 'Partial';
    }

    /**
     * Is EMI Pending
     */
    public function isPending(): bool
    {
        return in_array($this->status, [
            'Pending',
            'Partial',
            'Overdue'
        ]);
    }

    /**
     * Amount Due
     */
    public function amountDue(): float
    {
        return (float) $this->balance_amount;
    }

    /**
     * Formatted EMI
     */
    public function getFormattedEmiAttribute(): string
    {
        return number_format($this->emi_amount, 2);
    }

    /**
     * Formatted Paid
     */
    public function getFormattedPaidAttribute(): string
    {
        return number_format($this->paid_amount, 2);
    }

    /**
     * Formatted Balance
     */
    public function getFormattedBalanceAttribute(): string
    {
        return number_format($this->balance_amount, 2);
    }
}