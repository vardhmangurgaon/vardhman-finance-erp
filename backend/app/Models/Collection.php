<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Collection extends Model
{
    /**
     * Mass Assignable
     */
    protected $fillable = [

        'loan_id',

        'receipt_no',

        'collection_date',

        'amount',

        'payment_mode',

        'transaction_no',

        'remarks',

        'created_by',

        /*
        |--------------------------------------------------------------------------
        | Razorpay
        |--------------------------------------------------------------------------
        */

        'razorpay_order_id',

        'razorpay_payment_id',

        'razorpay_signature',

        'payment_link',

        'payment_status',

        'gateway_response',

    ];

    /**
     * Attribute Casting
     */
    protected $casts = [

        'collection_date' => 'date',

        'amount' => 'decimal:2',

        'gateway_response' => 'array',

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
     * User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(

            User::class,

            'created_by'

        );
    }

    /**
     * Collection Allocations
     */
    public function allocations(): HasMany
    {
        return $this->hasMany(

            CollectionAllocation::class

        );
    }

    /**
     * Customer (Through Loan)
     */
    public function customer()
    {
        return optional($this->loan)->customer;
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors
    |--------------------------------------------------------------------------
    */

    /**
     * Formatted Amount
     */
    public function getFormattedAmountAttribute(): string
    {
        return number_format(

            $this->amount,

            2

        );
    }

    /**
     * Formatted Date
     */
    public function getFormattedDateAttribute(): string
    {
        return $this->collection_date
            ? $this->collection_date->format('d-m-Y')
            : '';
    }

    /**
     * Is Razorpay Payment
     */
    public function getIsRazorpayAttribute(): bool
    {
        return $this->payment_mode === 'Razorpay';
    }

    /**
     * Is Successful
     */
    public function getIsSuccessfulAttribute(): bool
    {
        return $this->payment_status === 'Success';
    }

    /**
     * Is Pending
     */
    public function getIsPendingAttribute(): bool
    {
        return $this->payment_status === 'Pending';
    }

    /**
     * Is Failed
     */
    public function getIsFailedAttribute(): bool
    {
        return $this->payment_status === 'Failed';
    }
}