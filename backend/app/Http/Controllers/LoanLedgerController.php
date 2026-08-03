<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Services\LoanLedgerService;
use Illuminate\Http\Request;

class LoanLedgerController extends Controller
{
    /**
     * Loan Ledger Service
     */
    protected LoanLedgerService $service;

    /**
     * Constructor
     */
    public function __construct(
        LoanLedgerService $service
    ) {
        $this->service = $service;
    }

    /**
     * Loan Ledger
     */
    public function index(Request $request)
    {
        $loan = null;

        $ledger = collect();

        $summary = [

            'finance_amount' => 0,

            'total_collection' => 0,

            'outstanding' => 0,

            'pending_emi' => 0,

            'last_collection' => null,

            'next_emi' => null,

        ];

        if ($request->filled('search')) {

            $loan = Loan::with([
                'customer',
                'vehicle',
                'emiSchedules'
            ])
            ->where('loan_no', $request->search)

            ->orWhereHas('customer', function ($query) use ($request) {

                $query->where(
                    'customer_name',
                    'like',
                    '%' . $request->search . '%'
                )
                ->orWhere(
                    'mobile',
                    'like',
                    '%' . $request->search . '%'
                );

            })

            ->first();

            if ($loan) {

                $ledger = $this->service
                    ->ledger($loan);

                $summary = $this->service
                    ->summary($loan);

            }

        }

        return view(
            'loan-ledger.index',
            compact(
                'loan',
                'ledger',
                'summary'
            )
        );
    }

    /**
     * Print Loan Ledger
     */
    public function print($loanId)
    {
        $loan = Loan::with([
            'customer',
            'vehicle',
            'emiSchedules'
        ])->findOrFail($loanId);

        $ledger = $this->service
            ->ledger($loan);

        $summary = $this->service
            ->summary($loan);

        return view(
            'loan-ledger.print',
            compact(
                'loan',
                'ledger',
                'summary'
            )
        );
    }
}