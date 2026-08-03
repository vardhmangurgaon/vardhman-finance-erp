<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::latest()->get();

        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        $last = Customer::latest()->first();

        if($last){
            $number = intval(substr($last->customer_code,3)) + 1;
        }else{
            $number = 1;
        }

        $customerCode = 'CUS'.str_pad($number,6,'0',STR_PAD_LEFT);

        return view('customers.create',compact('customerCode'));
    }

    public function store(Request $request)
    {
        Customer::create([
            'customer_code'=>$request->customer_code,
            'customer_name'=>$request->customer_name,
            'father_name'=>$request->father_name,
            'mobile'=>$request->mobile,
            'aadhaar'=>$request->aadhaar,
            'pan'=>$request->pan,
            'address'=>$request->address,
            'city'=>$request->city,
            'state'=>$request->state,
            'pincode'=>$request->pincode,
        ]);

        return redirect('/customers')->with('success','Customer Saved Successfully');
    }
}