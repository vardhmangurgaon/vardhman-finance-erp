<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmiSchedule extends Model
{
    protected $fillable = [

        'loan_id',

        'emi_no',

        'due_date',

        'emi_amount',

        'paid_amount',

        'balance_amount',

        'paid_date',

        'status'

    ];

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }
}