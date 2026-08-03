<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Services\CustomerLedgerService;
use Illuminate\Http\Request;

class CustomerLedgerController extends Controller
{
    /**
     * Customer Ledger Service
     */
    protected CustomerLedgerService $service;

    /**
     * Constructor
     */
    public function __construct(CustomerLedgerService $service)
    {
        $this->service = $service;
    }

    /**
     * Customer Ledger
     */
    public function index(Request $request)
    {
        $customer = null;

        $ledger = collect();

        $summary = [

            'finance_amount'   => 0,

            'total_collection' => 0,

            'outstanding'      => 0,

            'loan_count'       => 0,

        ];

        if ($request->filled('search')) {

            $customer = Customer::with([
                'loans',
                'loans.vehicle',
                'loans.emiSchedules',
            ])

            ->where('customer_code', $request->search)

            ->orWhere('customer_name', 'like', '%' . $request->search . '%')

            ->orWhere('mobile', 'like', '%' . $request->search . '%')

            ->first();

            if ($customer) {

                $ledger = $this->service
                    ->ledger($customer);

                $summary = $this->service
                    ->summary($customer);

            }

        }

        return view(
            'customer-ledger.index',
            compact(
                'customer',
                'ledger',
                'summary'
            )
        );
    }

    /**
     * Print Customer Ledger
     */
    public function print($customerId)
    {
        $customer = Customer::with([
            'loans',
            'loans.vehicle',
            'loans.emiSchedules',
        ])->findOrFail($customerId);

        $ledger = $this->service
            ->ledger($customer);

        $summary = $this->service
            ->summary($customer);

        return view(
            'customer-ledger.print',
            compact(
                'customer',
                'ledger',
                'summary'
            )
        );
    }
}