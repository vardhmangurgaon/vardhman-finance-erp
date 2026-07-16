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
        'remarks'
    ];

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    public function emi()
    {
        return $this->belongsTo(EmiSchedule::class, 'emi_schedule_id');
    }
}