<?php

namespace App\Services;

use App\Models\Collection;
use App\Models\Customer;
use App\Models\Loan;

class ReportCenterService extends BaseReportService
{
    /**
     * Daily Collection Report
     */
    public function dailyCollection(string $fromDate, string $toDate)
    {
        return Collection::with([
                'loan.customer'
            ])
            ->whereBetween('collection_date', [
                $fromDate,
                $toDate
            ])
            ->orderBy('collection_date')
            ->orderBy('receipt_no')
            ->get();
    }

    /**
     * Daily Collection Summary
     */
    public function dailySummary(string $fromDate, string $toDate): array
    {
        $cash = Collection::whereBetween('collection_date', [
                $fromDate,
                $toDate
            ])
            ->where('payment_mode', 'Cash')
            ->sum('amount');

        $bank = Collection::whereBetween('collection_date', [
                $fromDate,
                $toDate
            ])
            ->whereIn('payment_mode', [
                'UPI',
                'Bank',
                'Cheque'
            ])
            ->sum('amount');

        return [

            'cash' => (float) $cash,

            'bank' => (float) $bank,

            'total' => (float) ($cash + $bank),

        ];
    }

    /**
     * Loan Register
     */
    public function loanRegister()
    {
        return Loan::with([
                'customer',
                'vehicle'
            ])
            ->orderBy('loan_no')
            ->get();
    }

    /**
     * Customer Register
     */
    public function customerRegister()
    {
        return Customer::orderBy('customer_name')
            ->get();
    }

    /**
     * Collection Register
     */
    public function collectionRegister(
        string $fromDate,
        string $toDate
    )
    {
        return Collection::with([
                'loan.customer'
            ])
            ->whereBetween('collection_date', [
                $fromDate,
                $toDate
            ])
            ->latest('collection_date')
            ->latest('id')
            ->get();
    }

    /**
     * Outstanding Report
     */
    public function outstandingReport()
    {
        return Loan::with([
                'customer',
                'emiSchedules'
            ])
            ->where('status', 'Active')
            ->get();
    }

    /**
     * Overdue Report
     */
    public function overdueReport()
    {
        return Loan::with([
                'customer',
                'emiSchedules'
            ])
            ->whereHas('emiSchedules', function ($query) {

                $query->where('status', 'Overdue');

            })
            ->get();
    }

    /**
     * EMI Due Report
     */
    public function emiDueReport()
    {
        return Loan::with([
                'customer',
                'emiSchedules'
            ])
            ->whereHas('emiSchedules', function ($query) {

                $query->whereIn('status', [

                    'Pending',

                    'Partial',

                    'Overdue'

                ]);

            })
            ->get();
    }

    /**
     * Cash Book Report
     */
    public function cashBook(
        string $fromDate,
        string $toDate
    )
    {
        $query = $this->paymentMode(

            $this->betweenDates(

                $this->transactionQuery(),

                $fromDate,

                $toDate

            ),

            ['Cash']

        );

        return $this->runningBalance(

            $query->orderBy('transaction_date')
                ->orderBy('id')
                ->get(),

            $this->openingBalance(
                ['Cash'],
                $fromDate
            )

        );
    }

    /**
     * Bank Book Report
     */
    public function bankBook(
        string $fromDate,
        string $toDate
    )
    {
        $query = $this->paymentMode(

            $this->betweenDates(

                $this->transactionQuery(),

                $fromDate,

                $toDate

            ),

            [

                'UPI',

                'Bank',

                'Cheque'

            ]

        );

        return $this->runningBalance(

            $query->orderBy('transaction_date')
                ->orderBy('id')
                ->get(),

            $this->openingBalance(

                [

                    'UPI',

                    'Bank',

                    'Cheque'

                ],

                $fromDate

            )

        );
    }

    /**
     * Overall Summary
     */
    public function summary(): array
    {
        return [

            'customers' => Customer::count(),

            'loans' => Loan::count(),

            'active_loans' => Loan::where(
                'status',
                'Active'
            )->count(),

            'closed_loans' => Loan::where(
                'status',
                'Closed'
            )->count(),

            'collections' => Collection::count(),

            'collection_amount' => (float) Collection::sum('amount'),

        ];
    }
}