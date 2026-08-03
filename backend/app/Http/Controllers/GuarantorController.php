<?php

namespace App\Http\Controllers;

use App\Models\Guarantor;
use App\Models\Customer;
use App\Models\Loan;
use Illuminate\Http\Request;

class GuarantorController extends Controller
{
    /**
     * Display Guarantor List
     */
    public function index()
    {
        $guarantors = Guarantor::with(['customer', 'loan'])
            ->latest()
            ->get();

        return view('guarantors.index', compact('guarantors'));
    }

    /**
     * Show Create Form
     */
    public function create()
    {
        $customers = Customer::orderBy('customer_name')->get();

        $loans = Loan::orderBy('loan_no')->get();

        $last = Guarantor::latest()->first();

        if ($last) {
            $number = intval(substr($last->guarantor_code, 2)) + 1;
        } else {
            $number = 1;
        }

        $guarantorCode = 'GU' . str_pad($number, 6, '0', STR_PAD_LEFT);

        return view(
            'guarantors.create',
            compact(
                'customers',
                'loans',
                'guarantorCode'
            )
        );
    }

    /**
     * Save Guarantor
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            'guarantor_code' => 'required|unique:guarantors,guarantor_code',

            'customer_id' => 'required|exists:customers,id',

            'loan_id' => 'nullable|exists:loans,id',

            'guarantor_name' => 'required|max:255',

            'mobile' => 'required|max:20',

        ]);

        $validated['father_name'] = $request->father_name;
        $validated['alternate_mobile'] = $request->alternate_mobile;
        $validated['aadhaar'] = $request->aadhaar;
        $validated['pan'] = $request->pan;
        $validated['occupation'] = $request->occupation;
        $validated['monthly_income'] = $request->monthly_income;
        $validated['address'] = $request->address;
        $validated['city'] = $request->city;
        $validated['state'] = $request->state;
        $validated['pincode'] = $request->pincode;
        $validated['relation'] = $request->relation;
        $validated['remarks'] = $request->remarks;
        $validated['status'] = $request->status;

        /*
        |-------------------------------------------------
        | Upload Photo
        |-------------------------------------------------
        */

        if ($request->hasFile('photo')) {

            $validated['photo'] = $request
                ->file('photo')
                ->store('guarantors', 'public');
        }

        /*
        |-------------------------------------------------
        | Upload Aadhaar
        |-------------------------------------------------
        */

        if ($request->hasFile('aadhaar_file')) {

            $validated['aadhaar_file'] = $request
                ->file('aadhaar_file')
                ->store('guarantors', 'public');
        }

        /*
        |-------------------------------------------------
        | Upload PAN
        |-------------------------------------------------
        */

        if ($request->hasFile('pan_file')) {

            $validated['pan_file'] = $request
                ->file('pan_file')
                ->store('guarantors', 'public');
        }

        Guarantor::create($validated);

        return redirect()
            ->route('guarantors.index')
            ->with(
                'success',
                'Guarantor Saved Successfully.'
            );
    }
}