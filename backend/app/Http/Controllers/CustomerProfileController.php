<?php

namespace App\Http\Controllers;

use App\Models\Customer;

class CustomerProfileController extends Controller
{
    public function show($id)
    {
        $customer = Customer::with([
            'loans.vehicle',
            'loans.guarantors',
            'loans.emiSchedules',
            'vehicles'
        ])->findOrFail($id);

        return view('customers.profile', compact('customer'));
    }
}