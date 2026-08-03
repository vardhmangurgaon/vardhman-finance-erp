<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
    protected $fillable = [
        'company_name',
        'company_code',
        'gst_number',
        'pan_number',
        'email',
        'mobile',
        'phone',
        'website',
        'address',
        'city',
        'district',
        'state',
        'country',
        'pincode',
        'logo',
        'bank_name',
        'account_name',
        'account_number',
        'ifsc',
        'branch',
        'upi_id',
        'razorpay_key',
        'razorpay_secret',
        'sms_sender',
        'sms_api',
        'whatsapp_number',
        'whatsapp_api',
        'daily_collection',
        'penalty_per_day'
    ];
}
