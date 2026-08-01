<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Customer;
use Illuminate\Http\Request;
use App\Models\EmiSchedule;
use Carbon\Carbon;

class LoanController extends Controller
{
    public function index()
    {
        $loans = Loan::with('customer')->latest()->get();

        return view('loans.index', compact('loans'));
    }

    public function create()
    {
        $customers = Customer::orderBy('customer_name')->get();

        $last = Loan::latest()->first();

        if ($last) {
            $number = intval(substr($last->loan_no, 2)) + 1;
        } else {
            $number = 1;
        }

        $loanNo = 'LN' . str_pad($number, 6, '0', STR_PAD_LEFT);

        return view('loans.create', compact('loanNo', 'customers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'loan_no'         => 'required|unique:loans,loan_no',
            'customer_id'     => 'required|exists:customers,id',
            'loan_date'       => 'required|date',
            'vehicle_price'   => 'required|numeric|min:0',
            'down_payment'    => 'required|numeric|min:0',
            'finance_amount'  => 'required|numeric|min:0',
            'interest_rate'   => 'required|numeric|min:0',
            'tenure'          => 'required|integer|min:1',
            'emi'             => 'required|numeric|min:0',
            'first_emi_date'  => 'required|date',
            'collection_type' => 'required',
            'processing_fee'  => 'nullable|numeric',
            'insurance'       => 'nullable|numeric',
            'other_charge'    => 'nullable|numeric',
            'remarks'         => 'nullable',
            'status'          => 'required',
        ]);

        
        $loan = Loan::create($validated);
        /*
|--------------------------------------------------------------------------
| Generate EMI Schedule
|--------------------------------------------------------------------------
*/

$dueDate = Carbon::parse($validated['first_emi_date']);

for ($i = 1; $i <= $validated['tenure']; $i++) {

    EmiSchedule::create([

        'loan_id'         => $loan->id,

        'emi_no'          => $i,

        'due_date'        => $dueDate,

        'emi_amount'      => $validated['emi'],

        'paid_amount'     => 0,

        'balance_amount'  => $validated['emi'],

        'status'          => 'Pending',

    ]);

    if ($validated['collection_type'] == 'Daily') {

        $dueDate = $dueDate->copy()->addDay();

    } elseif ($validated['collection_type'] == 'Weekly') {

        $dueDate = $dueDate->copy()->addWeek();

    } else {

        $dueDate = $dueDate->copy()->addMonth();

    }
}

        return redirect()
            ->route('loans.index')
            ->with('success', 'Loan created successfully.');
    }
}