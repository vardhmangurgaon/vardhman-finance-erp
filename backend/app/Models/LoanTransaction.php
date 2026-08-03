<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoanTransaction extends Model
{
    use HasFactory;

    protected $table = 'loan_transactions';

    protected $fillable = [

        'loan_id',
        'collection_id',
        'emi_schedule_id',

        'transaction_date',

        'voucher_type',

        'transaction_type',

        'particulars',

        'debit',

        'credit',

        'balance',

        'payment_mode',

        'reference_no',

        'remarks',

        'created_by',

    ];

    protected $casts = [

        'transaction_date' => 'date',

        'debit' => 'decimal:2',

        'credit' => 'decimal:2',

        'balance' => 'decimal:2',

    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    /**
     * Loan
     */
    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    /**
     * Collection
     */
    public function collection()
    {
        return $this->belongsTo(Collection::class);
    }

    /**
     * EMI Schedule
     */
    public function emiSchedule()
    {
        return $this->belongsTo(EmiSchedule::class);
    }

    /**
     * User
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    /**
     * By Loan
     */
    public function scopeLoan($query, $loanId)
    {
        return $query->where('loan_id', $loanId);
    }

    /**
     * Debit Entries
     */
    public function scopeDebit($query)
    {
        return $query->where('debit', '>', 0);
    }

    /**
     * Credit Entries
     */
    public function scopeCredit($query)
    {
        return $query->where('credit', '>', 0);
    }

    /**
     * Between Dates
     */
    public function scopeBetweenDates(
        $query,
        $fromDate,
        $toDate
    ) {
        return $query->whereBetween(
            'transaction_date',
            [$fromDate, $toDate]
        );
    }

    /**
     * Payment Mode
     */
    public function scopePaymentMode(
        $query,
        array $modes
    ) {
        return $query->whereIn(
            'payment_mode',
            $modes
        );
    }

    /**
     * Voucher Type
     */
    public function scopeVoucherType(
        $query,
        array $types
    ) {
        return $query->whereIn(
            'voucher_type',
            $types
        );
    }

    /**
     * Ledger Order
     */
    public function scopeLedger($query)
    {
        return $query
            ->orderBy('transaction_date')
            ->orderBy('id');
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors
    |--------------------------------------------------------------------------
    */

    /**
     * Amount
     */
    public function getAmountAttribute()
    {
        return $this->credit > 0
            ? $this->credit
            : $this->debit;
    }

    /**
     * Entry Type
     */
    public function getEntryTypeAttribute()
    {
        return $this->credit > 0
            ? 'Credit'
            : 'Debit';
    }
}